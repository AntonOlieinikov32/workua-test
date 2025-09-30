<?php
require_once 'config.php';
require_once 'functions.php';

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'shorten':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            echo json_encode(['error' => 'Method not allowed']);
            exit;
        }

        $input = json_decode(file_get_contents('php://input'), true);
        $url = $input['url'] ?? '';
        $expires = $input['expires'] ?? null;

        if (empty($url)) {
            http_response_code(400);
            echo json_encode(['error' => 'URL is required']);
            exit;
        }

        $result = shortenUrl($pdo, $url, $expires);

        if (isset($result['error'])) {
            http_response_code(400);
            echo json_encode($result);
        } else {
            echo json_encode($result);
        }
        break;

    case 'stats':
        $shortCode = $_GET['code'] ?? '';
        if (empty($shortCode)) {
            http_response_code(400);
            echo json_encode(['error' => 'Short code is required']);
            exit;
        }

        $stats = getUrlStats($pdo, $shortCode);
        if (!$stats) {
            http_response_code(404);
            echo json_encode(['error' => 'URL not found']);
        } else {
            echo json_encode($stats);
        }
        break;

    default:
        http_response_code(400);
        echo json_encode(['error' => 'Invalid action']);
}
?>