<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>URL Shortener</title>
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
            text-align: center;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
            color: #555;
        }
        input[type="url"], input[type="number"], select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        button {
            background-color: #007bff;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            width: 100%;
            margin-top: 10px;
        }
        button:hover {
            background-color: #0056b3;
        }
        .result {
            margin-top: 20px;
            padding: 15px;
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 4px;
            display: none;
        }
        .error {
            background-color: #f8d7da;
            border-color: #f5c6cb;
            color: #721c24;
        }
        .short-url {
            font-weight: bold;
            word-break: break-all;
        }
        .stats-link {
            margin-top: 10px;
            font-size: 14px;
        }
        .stats-link a {
            color: #007bff;
            text-decoration: none;
        }
        .stats-link a:hover {
            text-decoration: underline;
        }
        .expiration-options {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .expiration-options input[type="number"] {
            width: 100px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🔗 URL Shortener</h1>

        <form id="shortenForm">
            <div class="form-group">
                <label for="url">Enter URL to shorten:</label>
                <input type="url" id="url" name="url" required placeholder="https://example.com">
            </div>

            <div class="form-group">
                <label for="expiration">Link expiration:</label>
                <div class="expiration-options">
                    <select id="expirationType">
                        <option value="never">Never expires</option>
                        <option value="hours">Expires after</option>
                    </select>
                    <input type="number" id="expirationHours" min="1" max="8760" placeholder="24" style="display: none;">
                    <span id="hoursLabel" style="display: none;">hours</span>
                </div>
            </div>

            <button type="submit">Shorten URL</button>
        </form>

        <div id="result" class="result">
            <div id="resultContent"></div>
        </div>
    </div>

    <script>
        document.getElementById('expirationType').addEventListener('change', function() {
            const hoursInput = document.getElementById('expirationHours');
            const hoursLabel = document.getElementById('hoursLabel');

            if (this.value === 'hours') {
                hoursInput.style.display = 'inline-block';
                hoursLabel.style.display = 'inline';
            } else {
                hoursInput.style.display = 'none';
                hoursLabel.style.display = 'none';
            }
        });

        document.getElementById('shortenForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const url = document.getElementById('url').value;
            const expirationType = document.getElementById('expirationType').value;
            const expirationHours = document.getElementById('expirationHours').value;

            const data = {
                url: url
            };

            if (expirationType === 'hours' && expirationHours) {
                data.expires = parseInt(expirationHours);
            }

            try {
                const response = await fetch('/api.php?action=shorten', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                const resultDiv = document.getElementById('result');
                const resultContent = document.getElementById('resultContent');

                if (response.ok) {
                    resultDiv.className = 'result';
                    resultContent.innerHTML = `
                        <strong>Success!</strong><br>
                        <div class="short-url">Short URL: <a href="${result.short_url}" target="_blank">${result.short_url}</a></div>
                        ${result.expires_at ? `<div>Expires: ${new Date(result.expires_at).toLocaleString()}</div>` : ''}
                        <div class="stats-link">
                            <a href="/stats/${result.short_code}" target="_blank">View statistics</a>
                        </div>
                    `;
                } else {
                    resultDiv.className = 'result error';
                    resultContent.innerHTML = `<strong>Error:</strong> ${result.error}`;
                }

                resultDiv.style.display = 'block';
            } catch (error) {
                const resultDiv = document.getElementById('result');
                const resultContent = document.getElementById('resultContent');
                resultDiv.className = 'result error';
                resultContent.innerHTML = `<strong>Error:</strong> Failed to shorten URL`;
                resultDiv.style.display = 'block';
            }
        });
    </script>
</body>
</html>