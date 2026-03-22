#!/bin/bash

# Firewall Security Application - Setup & Run Script
# This script sets up and runs the Laravel application

set -e

echo "═══════════════════════════════════════════════════════════════"
echo "  🔐 FIREWALL SECURITY - Network Scanning Application"
echo "═══════════════════════════════════════════════════════════════"
echo ""

# Check if in the correct directory
if [ ! -f "artisan" ]; then
    echo "❌ Error: artisan file not found. Please run this script from the firewall-app directory."
    exit 1
fi

# Function to check if port is in use
port_in_use() {
    netstat -tuln 2>/dev/null | grep ":$1 " > /dev/null 2>&1
    return $?
}

# Function to find available port
find_available_port() {
    local port=$1
    while port_in_use $port; do
        port=$((port + 1))
    done
    echo $port
}

# Install/Update dependencies
echo "📦 Checking dependencies..."
if [ -d "vendor" ]; then
    echo "   ✓ Composer dependencies already installed"
else
    echo "   Installing composer dependencies..."
    composer install --no-interaction
fi

if [ -d "node_modules" ]; then
    echo "   ✓ NPM dependencies already installed"
else
    echo "   Installing npm dependencies..."
    npm install
fi

# Generate key if needed
if ! grep -q "APP_KEY=" .env; then
    echo ""
    echo "🔑 Generating application key..."
    php artisan key:generate
fi

# Build assets
echo ""
echo "🎨 Building assets..."
npm run build

# Find available port
PORT=$(find_available_port 8000)

if [ $PORT -ne 8000 ]; then
    echo ""
    echo "⚠️  Port 8000 is in use. Using port $PORT instead."
fi

# Start development server
echo ""
echo "═══════════════════════════════════════════════════════════════"
echo "  🚀 Starting Development Server"
echo "═══════════════════════════════════════════════════════════════"
echo ""
echo "  📍 Application URL: http://localhost:$PORT"
echo ""
echo "  Press Ctrl+C to stop the server"
echo ""
echo "═══════════════════════════════════════════════════════════════"
echo ""

php artisan serve --host=0.0.0.0 --port=$PORT
