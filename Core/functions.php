<?php

use Core\Response;
use Core\Session;
use Core\Csrf;

function dd($value)
{
    echo "<pre>";
    var_dump($value);
    echo "</pre>";

    die();
}

function urlIs($value) {
    return $_SERVER['REQUEST_URI'] === $value;
}

function abort($status = 404) {
    http_response_code($status);

    require base_path("views/{$status}.php");

    die();
}

function authorize($condition, $status = Response::FORBIDDEN) {
    if (! $condition) {
        abort($status);
    }
}

function base_path($path) {
    return BASE_PATH . $path;
}

function view($path, $attributes) {
    extract($attributes);

    require base_path('views/') . $path;
}

function redirect($path) {
    header("location: {$path}");
    exit();
}

function old($key, $default = null) {
    return Session::get('old')[$key] ?? $default;
}

/**
 * Get the current CSRF token
 */
function csrf_token(): string {
    return Csrf::token();
}

/**
 * Render a hidden input field for forms.
 */
function csrf_field(): string {
    return '<input type="hidden" name="' . Csrf::FIELD_NAME . '" value="' . htmlspecialchars(Csrf::token(), ENT_QUOTES) . '">';
}

/**
 * Build an authenticated URL for an uploaded file.
 * Use this instead of linking directly to /uploads/...
 *
 * @param string $area  One of the allow-listed areas in files/serve.php
 * @param string $file  The filename stored in the DB (e.g. document_file column value)
 * @param string $mode  'inline' (default) or 'download'
 */
function file_url($area, $file, $mode = 'inline') {
    if (!$file) return '';
    return '/files/serve?area=' . urlencode($area)
         . '&file=' . urlencode($file)
         . ($mode !== 'inline' ? '&mode=' . urlencode($mode) : '');
}

/**
 * Resolve the year selected in the "Year Filter" dropdown.
 *
 * - No `year` param (first page load) -> the current year (Asia/Manila)
 * - `year=all`                        -> null (no year filtering)
 * - `year=YYYY`                       -> that year
 * - Anything invalid                  -> falls back to the current year
 *
 * @return string|null  A 4-digit year, or null when "All Years" is selected
 */
function selected_year() {
    $year = $_GET['year'] ?? null;

    if ($year === 'all') {
        return null;
    }

    if ($year !== null && preg_match('/^\d{4}$/', $year)) {
        return $year;
    }

    return (new DateTime('now', new DateTimeZone('Asia/Manila')))->format('Y');
}