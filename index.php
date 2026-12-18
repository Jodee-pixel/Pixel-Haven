<?php
declare(strict_types=1);

$allowedPages = [
    'home',
    'index',
    'products',
    'cart',
    'contact',
];

$page = strtolower((string) filter_input(INPUT_GET, 'page', FILTER_UNSAFE_RAW));
if ($page === '' || $page === null) {
    $page = 'home';
}
if (!in_array($page, $allowedPages, true)) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

$scriptDirectory = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/index.php')), '/');
$projectBase = $scriptDirectory === '' ? '/' : $scriptDirectory . '/';

$htmlFile = __DIR__ . '/html/' . $page . '.html';
if (!is_file($htmlFile)) {
    http_response_code(404);
    echo 'Page not found.';
    exit;
}

$html = file_get_contents($htmlFile);
if ($html === false) {
    http_response_code(500);
    echo 'Unable to load page.';
    exit;
}

$html = preg_replace("/<base\\s+href=[\"'][^\"']*[\"']\\s*>/i", '<base href="' . htmlspecialchars($projectBase, ENT_QUOTES, 'UTF-8') . '">', $html, 1);
$html = preg_replace_callback(
    '/href="html\/([a-z]+)\.html([^"]*)"/i',
    static function (array $matches): string {
        $suffix = $matches[2];
        $separator = str_starts_with($suffix, '?') ? '&' : ($suffix === '' ? '' : '');
        return 'href="index.php?page=' . $matches[1] . $separator . ltrim($suffix, '?') . '"';
    },
    $html
) ?? $html;

header('Content-Type: text/html; charset=UTF-8');
echo $html;