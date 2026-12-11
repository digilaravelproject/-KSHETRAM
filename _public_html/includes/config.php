<?php
/**
 * Shared bootstrap: URL helpers + site settings. Requires PHP 8.0+ (tested target: 8.2+).
 * Works at a domain root (https://example.com/), in a sub-folder
 * (http://localhost/kshetram-realty/) and behind a reverse proxy.
 */
declare(strict_types=1);

if (is_file(__DIR__ . '/config.local.php')) {
    require __DIR__ . '/config.local.php';   // optional per-environment overrides
}
if (!defined('SITE_NAME'))     define('SITE_NAME', 'Kshetram Realty');
if (!defined('NOINDEX'))       define('NOINDEX', true);            // original export shipped with noindex,nofollow
if (!defined('FORM_TO_EMAIL')) define('FORM_TO_EMAIL', '');        // set in config.local.php to receive enquiries by mail
if (!defined('FORM_FROM_EMAIL')) define('FORM_FROM_EMAIL', 'no-reply@' . preg_replace('/[^a-z0-9.-]/i', '', explode(':', $_SERVER['HTTP_HOST'] ?? 'localhost')[0]));

/** URL path prefix of the project root, e.g. "" or "/kshetram-realty" (no trailing slash). */
function base_path(): string
{
    static $base = null;
    if ($base === null) {
        if (defined('BASE_PATH')) {
            $base = rtrim((string) BASE_PATH, '/');
        } else {
            // every public entry script (index.php, about.php, form-handler.php ...) sits in the project root
            $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
            $base = ($dir === '/' || $dir === '.') ? '' : rtrim($dir, '/');
        }
    }
    return $base;
}

/** Absolute origin, e.g. https://example.com */
function origin(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https')
        || (($_SERVER['SERVER_PORT'] ?? '') === '443');
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-z0-9.\-]+(:\d+)?$/i', $host)) {
        $host = 'localhost';
    }
    return ($https ? 'https' : 'http') . '://' . $host;
}

/** Site-relative URL: url() => "/base/", url('about.php') => "/base/about.php", url('#about') => "/base/#about" */
function url(string $path = ''): string
{
    return base_path() . '/' . ltrim($path, '/');
}

/** Absolute URL (needed by the Elementor JavaScript config). */
function abs_url(string $path = ''): string
{
    return origin() . url($path);
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/* ---- navigation active-state helpers (replace WordPress' current-menu-item logic) ---- */
function nav_is(string $key): bool
{
    return (($GLOBALS['page']['key'] ?? '') === $key);
}
function nav_li(string $key): string   { return nav_is($key) ? ' current-menu-item page_item current_page_item' : ''; }
function nav_a(string $key): string    { return nav_is($key) ? ' elementor-item-active' : ''; }
function nav_aria(string $key): string { return nav_is($key) ? ' aria-current="page"' : ''; }

function page_title(string $title): string
{
    return $title === SITE_NAME ? SITE_NAME : $title . ' – ' . SITE_NAME;
}
