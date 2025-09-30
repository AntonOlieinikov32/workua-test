<?php
require_once 'config.php';

function cleanupExpiredUrls($pdo) {
    $stmt = $pdo->prepare("DELETE FROM urls WHERE expires_at IS NOT NULL AND expires_at < NOW()");
    $stmt->execute();

    return $stmt->rowCount();
}

if (php_sapi_name() === 'cli') {
    $deletedCount = cleanupExpiredUrls($pdo);
    echo "Cleanup completed. Deleted {$deletedCount} expired URLs.\n";
} else {
    header('Content-Type: application/json');
    $deletedCount = cleanupExpiredUrls($pdo);
    echo json_encode(['deleted_count' => $deletedCount]);
}
?>