<?php
require_once 'config.php';
require_once 'functions.php';

$shortCode = $_GET['code'] ?? $shortCode ?? '';

if (empty($shortCode)) {
    http_response_code(400);
    echo "Short code is required";
    exit;
}

$stats = getUrlStats($pdo, $shortCode);

if (!$stats) {
    http_response_code(404);
    echo "URL not found";
    exit;
}

$url = $stats['url'];
$clickHistory = $stats['click_history'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Statistics - <?php echo htmlspecialchars($shortCode); ?></title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #f5f5f5;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
        }
        .url-info {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }
        .url-info h3 {
            margin-top: 0;
            color: #495057;
        }
        .stat-item {
            margin: 10px 0;
        }
        .stat-label {
            font-weight: 600;
            color: #6c757d;
        }
        .stat-value {
            color: #212529;
        }
        .short-url {
            word-break: break-all;
            font-family: monospace;
            background: #e9ecef;
            padding: 5px 8px;
            border-radius: 4px;
        }
        .original-url {
            word-break: break-all;
        }
        .chart-container {
            margin-top: 30px;
        }
        .chart-bar {
            display: flex;
            align-items: center;
            margin: 8px 0;
            font-size: 14px;
        }
        .chart-date {
            width: 100px;
            color: #6c757d;
        }
        .chart-bar-fill {
            background-color: #007bff;
            height: 20px;
            min-width: 2px;
            margin: 0 10px;
            border-radius: 2px;
        }
        .chart-count {
            color: #495057;
            font-weight: 500;
        }
        .back-link {
            margin-top: 30px;
        }
        .back-link a {
            color: #007bff;
            text-decoration: none;
        }
        .back-link a:hover {
            text-decoration: underline;
        }
        .status-badge {
            display: inline-block;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
            text-transform: uppercase;
        }
        .status-active {
            background-color: #d4edda;
            color: #155724;
        }
        .status-expired {
            background-color: #f8d7da;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📊 URL Statistics</h1>

        <div class="url-info">
            <h3>URL Information</h3>

            <div class="stat-item">
                <span class="stat-label">Short Code:</span>
                <span class="stat-value short-url"><?php echo htmlspecialchars($url['short_code']); ?></span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Short URL:</span>
                <span class="stat-value">
                    <a href="http://localhost:8080/<?php echo htmlspecialchars($url['short_code']); ?>"
                       target="_blank" class="short-url">
                        http://localhost:8080/<?php echo htmlspecialchars($url['short_code']); ?>
                    </a>
                </span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Original URL:</span>
                <span class="stat-value original-url">
                    <a href="<?php echo htmlspecialchars($url['original_url']); ?>" target="_blank">
                        <?php echo htmlspecialchars($url['original_url']); ?>
                    </a>
                </span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Status:</span>
                <span class="stat-value">
                    <?php if ($url['expires_at'] && strtotime($url['expires_at']) < time()): ?>
                        <span class="status-badge status-expired">Expired</span>
                    <?php else: ?>
                        <span class="status-badge status-active">Active</span>
                    <?php endif; ?>
                </span>
            </div>

            <div class="stat-item">
                <span class="stat-label">Created:</span>
                <span class="stat-value"><?php echo date('Y-m-d H:i:s', strtotime($url['created_at'])); ?></span>
            </div>

            <?php if ($url['expires_at']): ?>
            <div class="stat-item">
                <span class="stat-label">Expires:</span>
                <span class="stat-value"><?php echo date('Y-m-d H:i:s', strtotime($url['expires_at'])); ?></span>
            </div>
            <?php endif; ?>

            <div class="stat-item">
                <span class="stat-label">Total Clicks:</span>
                <span class="stat-value"><strong><?php echo number_format($url['click_count']); ?></strong></span>
            </div>
        </div>

        <?php if (!empty($clickHistory)): ?>
        <div class="chart-container">
            <h3>Click History (Last 30 Days)</h3>
            <?php
            $maxClicks = max(array_column($clickHistory, 'clicks_count'));
            foreach ($clickHistory as $day):
                $percentage = $maxClicks > 0 ? ($day['clicks_count'] / $maxClicks) * 100 : 0;
            ?>
            <div class="chart-bar">
                <div class="chart-date"><?php echo date('M d', strtotime($day['click_date'])); ?></div>
                <div class="chart-bar-fill" style="width: <?php echo max(2, $percentage); ?>%;"></div>
                <div class="chart-count"><?php echo $day['clicks_count']; ?> clicks</div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <div class="back-link">
            <a href="/">← Create New Short URL</a>
        </div>
    </div>
</body>
</html>