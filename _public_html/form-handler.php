<?php
/**
 * Replacement for WordPress' admin-ajax "elementor_pro_forms_send_form" endpoint.
 * The Elementor Pro form script POSTs here (ElementorProFrontendConfig.ajaxurl) and expects the
 * same JSON envelope WordPress produced:  {success:true|false, data:{message, errors?, data}}.
 *
 * Every valid submission is appended to storage/submissions.jsonl and, if FORM_TO_EMAIL is set
 * in includes/config.local.php, also e-mailed with mail().
 */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

function respond(bool $ok, string $message, array $extra = [], int $status = 200): never
{
    http_response_code($status);
    echo json_encode(['success' => $ok, 'data' => array_merge(['message' => $message, 'data' => []], $extra)],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    respond(false, 'Your submission failed because of an error.', [], 405);
}

// same-origin check (Origin/Referer host must equal our host)
$src = $_SERVER['HTTP_ORIGIN'] ?? $_SERVER['HTTP_REFERER'] ?? '';
if ($src !== '' && parse_url($src, PHP_URL_HOST) !== parse_url(origin(), PHP_URL_HOST)) {
    respond(false, 'Your submission failed because of an error.', [], 403);
}

$f = $_POST['form_fields'] ?? [];
if (!is_array($f)) { $f = []; }
$clean = [];
foreach ($f as $k => $v) {
    $k = preg_replace('/[^a-z0-9_]/i', '', (string) $k);
    $v = is_array($v) ? implode(', ', array_map('strval', $v)) : (string) $v;
    $clean[$k] = trim(mb_substr($v, 0, 5000));
}

$errors = [];
foreach (['name' => 'Full name', 'mobile' => 'Mobile number'] as $key => $label) {
    if (($clean[$key] ?? '') === '') { $errors[$key] = 'This field is required.'; }
}
if (($clean['email'] ?? '') !== '' && !filter_var($clean['email'], FILTER_VALIDATE_EMAIL)) {
    $errors['email'] = 'Please enter a valid email address.';
}
if (($clean['mobile'] ?? '') !== '' && !preg_match('/^[0-9()#&+*\-=. ]+$/', $clean['mobile'])) {
    $errors['mobile'] = 'Only numbers and phone characters (#, -, *, etc) are accepted.';
}
if ($errors) {
    respond(false, 'Please check the form and try again.', ['errors' => $errors]);
}

$record = [
    'time'  => date('c'),
    'ip'    => $_SERVER['REMOTE_ADDR'] ?? '',
    'form'  => (string) ($_POST['form_id'] ?? ''),
    'page'  => (string) ($_POST['referer_title'] ?? ''),
    'fields'=> $clean,
];
$dir = __DIR__ . '/storage';
if (is_dir($dir) || @mkdir($dir, 0750, true)) {
    @file_put_contents($dir . '/submissions.jsonl', json_encode($record, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . "\n", FILE_APPEND | LOCK_EX);
}

if (FORM_TO_EMAIL !== '') {
    $body = '';
    foreach ($clean as $k => $v) { $body .= ucfirst($k) . ': ' . $v . "\n"; }
    $headers = 'From: ' . FORM_FROM_EMAIL . "\r\nContent-Type: text/plain; charset=UTF-8";
    if (($clean['email'] ?? '') !== '') { $headers .= "\r\nReply-To: " . str_replace(["\r", "\n"], '', $clean['email']); }
    @mail(FORM_TO_EMAIL, '=?UTF-8?B?' . base64_encode('New enquiry – ' . SITE_NAME) . '?=', $body, $headers);
}

respond(true, 'Your submission was successful.');
