<?php
/**
 * ============================================================
 * mediavg.ru/u/<slug>          → account.mediavg.ru/index.php?route=/u/<slug>
 * mediavg.ru/u/<slug>/r/<id>   → account.mediavg.ru/index.php?route=/u/<slug>/r/<id>
 *
 * Куда положить: ~/mediavg.ru/public_html/u.php
 * ============================================================
 */

$slug    = isset($_GET['slug'])    ? trim($_GET['slug'])    : '';
$release = isset($_GET['release']) ? trim($_GET['release']) : '';

if ($slug === '' || !preg_match('/^[A-Za-z0-9а-яёА-ЯЁ_-]+$/u', $slug)) {
    http_response_code(404);
    echo "Профиль не найден";
    exit;
}

// Build target URL
$routePath = '/u/' . $slug;
if ($release !== '' && preg_match('/^\d+$/', $release)) {
    $routePath .= '/r/' . $release;
}
$targetUrl = 'https://account.mediavg.ru/index.php?route=' . rawurlencode($routePath);

// Fetch via cURL
$ch = curl_init($targetUrl);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_MAXREDIRS      => 3,
    CURLOPT_TIMEOUT        => 15,
    CURLOPT_CONNECTTIMEOUT => 8,
    CURLOPT_SSL_VERIFYPEER => true,
    CURLOPT_SSL_VERIFYHOST => 2,
    CURLOPT_USERAGENT      => 'MediaVisionPublicProxy/1.0 (+mediavg.ru)',
    CURLOPT_HTTPHEADER     => [
        'X-Forwarded-Host: mediavg.ru',
        'X-Forwarded-Proto: https',
        'X-Forwarded-For: ' . ($_SERVER['REMOTE_ADDR'] ?? ''),
        'Accept: text/html,application/xhtml+xml',
        'Accept-Language: ' . ($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? 'ru,en;q=0.9'),
    ],
]);

$body     = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($body === false) {
    http_response_code(502);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Профиль временно недоступен. Попробуйте обновить страницу.";
    exit;
}

if ($httpCode === 404) {
    http_response_code(404);
    header('Content-Type: text/html; charset=UTF-8');
    echo "Не найдено";
    exit;
}

if ($httpCode >= 500) {
    http_response_code(502);
    header('Content-Type: text/plain; charset=UTF-8');
    echo "Профиль временно недоступен (server error $httpCode). Попробуйте позже.";
    exit;
}

/*
 * Rewrite relative URLs so CSS / images / JS / audio load from account.mediavg.ru
 * (the source server) rather than mediavg.ru/...
 *
 * IMPORTANT: ссылки на ВНУТРЕННИЕ страницы профиля (вида /u/<slug>(/r/<id>)?)
 * НЕ переписываем — пусть остаются относительными, чтобы пользователь
 * оставался в красивом домене mediavg.ru/u/...
 */
$body = preg_replace_callback(
    '#(href|src)\s*=\s*"(/[^"]*)"#i',
    function ($m) {
        $url = $m[2];
        // Keep /u/... links on mediavg.ru
        if (preg_match('#^/u/[A-Za-z0-9а-яёА-ЯЁ_-]+(/r/\d+)?/?$#u', $url)) {
            return $m[0];
        }
        return $m[1] . '="https://account.mediavg.ru' . $url . '"';
    },
    $body
);
$body = preg_replace_callback(
    "#(href|src)\s*=\s*'(/[^']*)'#i",
    function ($m) {
        $url = $m[2];
        if (preg_match('#^/u/[A-Za-z0-9а-яёА-ЯЁ_-]+(/r/\d+)?/?$#u', $url)) {
            return $m[0];
        }
        return $m[1] . "='https://account.mediavg.ru" . $url . "'";
    },
    $body
);
// background-image: url(/...)
$body = preg_replace(
    '#url\(\s*"?(/[^")]*)"?\s*\)#i',
    'url("https://account.mediavg.ru$1")',
    $body
);

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: public, max-age=120');
echo $body;
