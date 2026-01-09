#!/bin/bash

# Script de démarrage Railway avec PHP built-in server
# Pour Laravel en production

set -e

echo "Starting Laravel application on Railway..."

# Définir le port (Railway fournit $PORT)
PORT=${PORT:-8080}

echo "Port: $PORT"
echo "Document Root: /app/public"

# Créer le .env si nécessaire
if [ ! -f .env ]; then
    cp .env.example .env 2>/dev/null || true
    php artisan key:generate --force 2>/dev/null || true
fi

# S'assurer que les caches sont bons
php artisan config:cache 2>/dev/null || true
php artisan view:cache 2>/dev/null || true

# Démarrer serveur PHP depuis le dossier public
cd /app/public
php -S 0.0.0.0:${PORT} /app/server.php

echo "Application started successfully on port ${PORT}"
