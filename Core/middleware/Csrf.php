<?php

namespace Core\middleware;

use Core\Csrf as CsrfToken;

class Csrf
{
  /**
   * Methods that must be protected against CSRF.
   * GET/HEAD/OPTIONS are safe (idempotent) and not checked.
   */
  private const PROTECTED_METHODS = ['POST', 'PUT', 'PATCH', 'DELETE'];

  public function handle()
  {
    // Determine the effective method (respect method-spoofing via _method)
    $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
    if (isset($_POST['_method'])) {
      $method = strtoupper($_POST['_method']);
    }
    $method = strtoupper($method);

    if (!in_array($method, self::PROTECTED_METHODS, true)) {
      return;
    }

    $supplied = CsrfToken::fromRequest();

    if (!CsrfToken::verify($supplied)) {
      // If this is an AJAX/JSON request, respond with JSON 419.
      $isAjax = (
        !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
      ) || (
        !empty($_SERVER['HTTP_ACCEPT']) &&
        strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false
      ) || (
        !empty($_SERVER['CONTENT_TYPE']) &&
        strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false
      );

      if ($isAjax) {
        http_response_code(419);
        header('Content-Type: application/json');
        echo json_encode([
          'success' => false,
          'error'   => 'CSRF token mismatch or missing. Please refresh the page and try again.',
        ]);
        exit;
      }

      // Non-AJAX: redirect back with a flash error.
      \Core\Session::flash('errors', ['csrf' => 'Your session expired. Please refresh the page and try again.']);
      header('Location: ' . ($_SERVER['HTTP_REFERER'] ?? '/'));
      exit;
    }
  }
}