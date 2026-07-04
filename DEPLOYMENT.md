# Joussor Cloud Deployment

This project can be deployed to any Linux cloud server that supports Docker.

## Recommended Simple Setup

Use one Ubuntu VPS with:

- Docker and Docker Compose
- One domain name pointed to the server IP
- Ports `80` and `443` open

The production stack includes:

- Frontend: Next.js
- Backend: Laravel API
- Database: PostgreSQL
- Public HTTPS proxy: Caddy

## 1. Prepare The Server

On the server, install Docker and Docker Compose.

Then upload or clone the project into a folder such as:

```bash
/opt/joussor
```

## 2. Point The Domain

In your domain DNS settings, add:

```text
Type: A
Name: @
Value: YOUR_SERVER_IP
```

If you want `www`, add:

```text
Type: CNAME
Name: www
Value: your-domain.com
```

## 3. Create Production Environment File

Copy the example file:

```bash
cp .env.production.example .env.production
```

Edit these values:

```text
APP_DOMAIN=your-domain.com
NEXT_PUBLIC_API_URL=https://your-domain.com/api
APP_URL=https://your-domain.com
FRONTEND_URL=https://your-domain.com
DB_PASSWORD=a-long-random-password
```

Generate a Laravel key:

```bash
docker compose -f docker-compose.prod.yml run --rm backend php artisan key:generate --show
```

Put the generated value into:

```text
APP_KEY=base64:...
```

## 4. Start Production

```bash
docker compose -f docker-compose.prod.yml --env-file .env.production up -d --build
```

Caddy will automatically request and renew the SSL certificate.

## 5. Check The App

Open:

```text
https://your-domain.com
```

Backend health check:

```text
https://your-domain.com/up
```

## Useful Commands

View running services:

```bash
docker compose -f docker-compose.prod.yml --env-file .env.production ps
```

View logs:

```bash
docker compose -f docker-compose.prod.yml --env-file .env.production logs -f
```

Restart:

```bash
docker compose -f docker-compose.prod.yml --env-file .env.production restart
```

Stop:

```bash
docker compose -f docker-compose.prod.yml --env-file .env.production down
```

## Notes

- Do not use the local `docker-compose.yml` for production.
- Keep `.env.production` private and do not commit it.
- Use a real mail provider before enabling production emails.
- Take regular backups of the PostgreSQL volume.
