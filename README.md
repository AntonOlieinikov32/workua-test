# URL Shortener Service

A PHP + MySQL URL shortener service with click tracking and expiration support, containerized with Docker.

## Features

- **URL Shortening**: Convert long URLs into short, shareable links
- **Expiration Control**: Set custom expiration times for links (optional)
- **Click Tracking**: Track clicks with IP address and user agent
- **Statistics Dashboard**: View detailed click statistics and history
- **RESTful API**: JSON API for programmatic access
- **Containerized**: Easy deployment with Docker Compose

## Quick Start

1. **Clone and start the service:**
   ```bash
   docker-compose up -d
   ```

2. **Access the application:**
   - Web interface: http://localhost:8080
   - API endpoint: http://localhost:8080/api.php

3. **Create a short URL:**
   - Visit http://localhost:8080
   - Enter a URL and optionally set expiration time
   - Get your shortened URL and statistics link

## API Usage

### Shorten URL
```bash
curl -X POST http://localhost:8080/api.php?action=shorten \
  -H "Content-Type: application/json" \
  -d '{"url": "https://example.com", "expires": 24}'
```

Response:
```json
{
  "short_code": "aBc123",
  "short_url": "http://localhost:8080/aBc123",
  "expires_at": "2024-01-02 12:00:00"
}
```

### Get Statistics
```bash
curl http://localhost:8080/api.php?action=stats&code=aBc123
```

## File Structure

```
├── docker-compose.yml       # Docker services configuration
├── Dockerfile.php          # PHP container setup
├── nginx.conf              # Nginx configuration
├── init.sql                # Database schema
└── src/
    ├── index.php           # Main router
    ├── config.php          # Database configuration
    ├── functions.php       # Core URL shortening logic
    ├── api.php            # REST API endpoints
    ├── home.php           # Web interface
    ├── stats.php          # Statistics page
    └── cleanup.php        # Expired URL cleanup script
```

## Database Schema

- **urls**: Stores original URLs, short codes, expiration times, and click counts
- **clicks**: Records each click with timestamp, IP, and user agent

## Cleanup

Run the cleanup script to remove expired URLs:

```bash
# Via web
curl http://localhost:8080/cleanup.php

# Via CLI in container
docker-compose exec php php /var/www/html/cleanup.php
```

## Configuration

Environment variables (defined in docker-compose.yml):
- `DB_HOST`: MySQL host (default: mysql)
- `DB_NAME`: Database name (default: url_shortener)
- `DB_USER`: Database user (default: root)
- `DB_PASSWORD`: Database password (default: rootpassword)

## Development

To modify the service:

1. **Edit source files** in the `src/` directory
2. **Restart PHP container** to apply changes:
   ```bash
   docker-compose restart php
   ```

3. **View logs:**
   ```bash
   docker-compose logs -f
   ```

## URLs

- **Home**: http://localhost:8080
- **Short URL**: http://localhost:8080/{short_code}
- **Statistics**: http://localhost:8080/stats/{short_code}
- **API**: http://localhost:8080/api.php?action={action}