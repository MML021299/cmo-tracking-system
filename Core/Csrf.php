<?php

namespace Core;

class Csrf
{
  public const SESSION_KEY = '_csrf_token';
  public const HEADER_NAME = 'X-CSRF-Token';
  public const FIELD_NAME  = '_token';

  /**
   * Get the current token, generating one if none exists.
   */
  public static function token(): string
  {
    if (empty($_SESSION[self::SESSION_KEY])) {
      $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
    }

    return $_SESSION[self::SESSION_KEY];
  }

  /**
   * Generate a fresh token (call on login / logout / privilege change).
   */
  public static function rotate(): string
  {
    $_SESSION[self::SESSION_KEY] = bin2hex(random_bytes(32));
    return $_SESSION[self::SESSION_KEY];
  }

  /**
   * Verify a supplied token against the session token.
   * Uses hash_equals to prevent timing attacks.
   */
  public static function verify(?string $supplied): bool
  {
    $expected = $_SESSION[self::SESSION_KEY] ?? null;

    if (empty($expected) || empty($supplied)) {
      return false;
    }

    return hash_equals($expected, $supplied);
  }

  /**
   * Pull the token out of a request — header first, then POST body.
   */
  public static function fromRequest(): ?string
  {
    // Check header (works for both real header and nginx/apache emulation)
    $header = $_SERVER['HTTP_' . str_replace('-', '_', strtoupper(self::HEADER_NAME))] ?? null;
    if (!empty($header)) {
      return $header;
    }

    // Fallback to POST body (works for classic form submissions)
    return $_POST[self::FIELD_NAME] ?? null;
  }
}