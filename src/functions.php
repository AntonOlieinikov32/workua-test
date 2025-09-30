<?php
function generateShortCode($length = 6) {
    $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $shortCode = '';
    for ($i = 0; $i < $length; $i++) {
        $shortCode .= $characters[rand(0, strlen($characters) - 1)];
    }
    return $shortCode;
}

function isValidUrl($url) {
    return filter_var($url, FILTER_VALIDATE_URL) !== false;
}

function shortenUrl($pdo, $originalUrl, $expirationHours = null) {
    if (!isValidUrl($originalUrl)) {
        return ['error' => 'Invalid URL'];
    }

    do {
        $shortCode = generateShortCode();
        $stmt = $pdo->prepare("SELECT id FROM urls WHERE short_code = ?");
        $stmt->execute([$shortCode]);
    } while ($stmt->fetch());

    $expiresAt = null;
    if ($expirationHours && is_numeric($expirationHours) && $expirationHours > 0) {
        $expiresAt = date('Y-m-d H:i:s', strtotime("+{$expirationHours} hours"));
    }

    $stmt = $pdo->prepare("INSERT INTO urls (original_url, short_code, expires_at) VALUES (?, ?, ?)");
    $stmt->execute([$originalUrl, $shortCode, $expiresAt]);

    return [
        'short_code' => $shortCode,
        'short_url' => "http://localhost:8080/{$shortCode}",
        'expires_at' => $expiresAt
    ];
}

function getOriginalUrl($pdo, $shortCode) {
    $stmt = $pdo->prepare("
        SELECT id, original_url, expires_at
        FROM urls
        WHERE short_code = ?
        AND (expires_at IS NULL OR expires_at > NOW())
    ");
    $stmt->execute([$shortCode]);
    return $stmt->fetch();
}

function recordClick($pdo, $urlId, $ipAddress, $userAgent) {
    $stmt = $pdo->prepare("INSERT INTO clicks (url_id, ip_address, user_agent) VALUES (?, ?, ?)");
    $stmt->execute([$urlId, $ipAddress, $userAgent]);

    $stmt = $pdo->prepare("UPDATE urls SET click_count = click_count + 1 WHERE id = ?");
    $stmt->execute([$urlId]);
}

function getUrlStats($pdo, $shortCode) {
    $stmt = $pdo->prepare("
        SELECT u.original_url, u.short_code, u.created_at, u.expires_at, u.click_count,
               COUNT(c.id) as total_clicks
        FROM urls u
        LEFT JOIN clicks c ON u.id = c.url_id
        WHERE u.short_code = ?
        GROUP BY u.id
    ");
    $stmt->execute([$shortCode]);
    $url = $stmt->fetch();

    if (!$url) {
        return null;
    }

    $stmt = $pdo->prepare("
        SELECT DATE(clicked_at) as click_date, COUNT(*) as clicks_count
        FROM clicks c
        JOIN urls u ON c.url_id = u.id
        WHERE u.short_code = ?
        GROUP BY DATE(clicked_at)
        ORDER BY click_date DESC
        LIMIT 30
    ");
    $stmt->execute([$shortCode]);
    $clickHistory = $stmt->fetchAll();

    return [
        'url' => $url,
        'click_history' => $clickHistory
    ];
}
?>