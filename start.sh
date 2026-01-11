#!/bin/bash

# Script de démarrage Railway avec PHP built-in server
# Pour Laravel en production

set -e

echo "=== Starting Laravel application on Railway ==="

# Définir le port (Railway fournit $PORT)
PORT=${PORT:-8080}

echo "Port: $PORT"
echo "Working directory: $(pwd)"
echo "Files in /app:"
ls -la /app/ || true

# Vérifier que les fichiers essentiels existent
if [ ! -f /app/public/index.php ]; then
    echo "ERROR: /app/public/index.php not found!"
    ls -la /app/public/ || true
    exit 1
fi

# Créer le .env si nécessaire
if [ ! -f /app/.env ]; then
    echo "Creating .env from .env.example..."
    cp /app/.env.example /app/.env 2>/dev/null || true
    php /app/artisan key:generate --force 2>/dev/null || true
fi

# S'assurer que les permissions sont bonnes
chmod -R 775 /app/storage /app/bootstrap/cache 2>/dev/null || true

# Clear et rebuild les caches
cd /app
echo "Clearing all caches..."
php artisan cache:clear 2>/dev/null || true
php artisan config:clear 2>/dev/null || true
php artisan route:clear 2>/dev/null || true
php artisan view:clear 2>/dev/null || true

# Remove old cached files from build
rm -f /app/bootstrap/cache/routes-v7.php 2>/dev/null || true
rm -f /app/bootstrap/cache/config.php 2>/dev/null || true

echo "Building fresh caches..."
# NE PAS cacher la config en production Railway - les variables d'environnement
# sont injectées au runtime et le cache peut devenir obsolète
# php artisan config:cache 2>/dev/null || true
# NE PAS cacher les routes - cela cause des problèmes avec Railway
# php artisan route:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

echo "Running database migrations..."
php artisan migrate --force --no-interaction 2>&1 || echo "Migration failed (might be normal if already migrated)"

echo "Checking ADMIN_TOKEN configuration..."
php -r "echo 'ADMIN_TOKEN is ' . (getenv('ADMIN_TOKEN') ? 'SET' : 'NOT SET') . PHP_EOL;"

echo "Listing API routes (no cache)..."
php artisan route:list --path=api/visitor 2>&1 | head -10 || echo "Failed to list routes"

echo "=== Starting PHP server on 0.0.0.0:${PORT} ==="
echo "Document root: /app/public"
echo "Router script: /app/server.php"

# Démarrer serveur PHP
exec php -S 0.0.0.0:${PORT} -t /app/public /app/server.php
