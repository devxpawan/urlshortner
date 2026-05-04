<?php
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/UrlModel.php';

$shortCode = $_GET['shortcode'] ?? $_GET['code'] ?? null;

if (!$shortCode) {
    http_response_code(400);
    die('Short code not provided.');
}

$urlModel = new UrlModel($pdo);
$row = $urlModel->getByShortCode($shortCode);

if (!$row) {
    http_response_code(404);
    die('URL not found.');
}

$urlModel->incrementClicks($shortCode);
header('Location: ' . $row['original_url'], true, 302);
exit;