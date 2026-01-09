#!/bin/bash

# Script de démarrage Railway avec PHP-FPM et Nginx simulé
# Pour Laravel en production

set -e

echo "🚀 Starting Laravel application on Railway..."

# Définir le port (Railway fournit $PORT)
PORT=${PORT:-8080}

echo "📍 Port: $PORT"
echo "📂 Document Root: /app/public"

# Démarrer serveur PHP avec routeur personnalisé pour MIME types corrects
php -S 0.0.0.0:${PORT} server.php

echo "✅ Application started successfully on port ${PORT}"
