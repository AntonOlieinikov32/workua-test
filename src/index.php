<?php
require_once 'config.php';
require_once 'functions.php';

$requestUri = trim($_SERVER['REQUEST_URI'], '/');

if (empty($requestUri) || $requestUri === 'index.php') {
    include 'home.php';
    exit;
}

if (strpos($requestUri, 'api.php') === 0) {
    include 'api.php';
    exit;
}

if (strpos($requestUri, 'stats/') === 0) {
    $shortCode = substr($requestUri, 6);
    include 'stats.php';
    exit;
}

$shortCode = $requestUri;
$urlData = getOriginalUrl($pdo, $shortCode);

if (!$urlData) {
    http_response_code(404);
    echo "URL not found or expired";
    exit;
}

$ipAddress = $_SERVER['REMOTE_ADDR'];
$userAgent = $_SERVER['HTTP_USER_AGENT'] ?? '';

recordClick($pdo, $urlData['id'], $ipAddress, $userAgent);

header("Location: " . $urlData['original_url']);
exit;
?>