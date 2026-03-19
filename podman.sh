#!/bin/bash

# wa-system-lotto installer for Podman

set -e

echo "🚀 Starting Podman setup for wa-system-lotto..."

# 1. Check for database.sqlite, generate if missing
if [ ! -f "database.sqlite" ]; then
    echo "📦 database.sqlite not found. Generating from migrations..."
    cd generate_db
    if [ ! -d "node_modules" ]; then
        echo "📥 Installing dependencies for generate_db..."
        npm install
    fi
    echo "⚙️ Running migrations and seeders..."
    npm run migrate
    npm run seed
    cd ..
    echo "✅ database.sqlite generated successfully."
else
    echo "✅ database.sqlite already exists."
fi

# 2. Run podman-compose
echo "🐳 Starting containers with podman-compose..."
podman-compose -f podman-compose.yml up -d --build

echo ""
echo "🎉 Setup complete!"
echo "📍 Application should be available at http://localhost"
echo "📄 Logs: podman logs -f wa-system-lotto"
