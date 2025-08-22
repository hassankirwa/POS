#!/bin/bash

# POS System Development Startup Script
# This script starts both the Laravel backend and Next.js frontend

echo "🚀 Starting POS System Development Environment..."

# Function to check if a port is available
check_port() {
    if lsof -Pi :$1 -sTCP:LISTEN -t >/dev/null ; then
        return 1
    else
        return 0
    fi
}

# Function to start backend
start_backend() {
    echo "📦 Starting Laravel Backend (Port 8000)..."
    cd POS-Backend
    
    # Check if .env exists
    if [ ! -f .env ]; then
        echo "⚠️  .env file not found in backend. Creating from .env.example..."
        if [ -f .env.example ]; then
            cp .env.example .env
            php artisan key:generate
        else
            echo "❌ .env.example not found. Please set up backend manually."
            exit 1
        fi
    fi
    
    # Check if vendor directory exists
    if [ ! -d vendor ]; then
        echo "📥 Installing Composer dependencies..."
        composer install
    fi
    
    # Start the backend server in background
    php artisan serve > backend.log 2>&1 &
    BACKEND_PID=$!
    echo "✅ Backend started with PID: $BACKEND_PID"
    
    cd ..
}

# Function to start frontend
start_frontend() {
    echo "🎨 Starting Next.js Frontend (Port 3000)..."
    cd POS-Frontend
    
    # Check if node_modules exists
    if [ ! -d node_modules ]; then
        echo "📥 Installing Node.js dependencies..."
        npm install
    fi
    
    # Check if .env.local exists
    if [ ! -f .env.local ]; then
        echo "⚠️  .env.local not found. Creating with default values..."
        cat > .env.local << EOF
# Backend API Configuration
NEXT_PUBLIC_API_URL=http://localhost:8000/api

# App Configuration
NEXT_PUBLIC_APP_NAME="POS System"
NEXT_PUBLIC_APP_VERSION="1.0.0"
EOF
    fi
    
    # Start the frontend server in background
    npm run dev > frontend.log 2>&1 &
    FRONTEND_PID=$!
    echo "✅ Frontend started with PID: $FRONTEND_PID"
    
    cd ..
}

# Function to cleanup on exit
cleanup() {
    echo ""
    echo "🛑 Shutting down servers..."
    
    if [ ! -z "$BACKEND_PID" ]; then
        kill $BACKEND_PID 2>/dev/null
        echo "✅ Backend server stopped"
    fi
    
    if [ ! -z "$FRONTEND_PID" ]; then
        kill $FRONTEND_PID 2>/dev/null
        echo "✅ Frontend server stopped"
    fi
    
    exit 0
}

# Set up trap for cleanup
trap cleanup SIGINT SIGTERM

# Check if ports are available
if ! check_port 8000; then
    echo "❌ Port 8000 is already in use. Please stop the process using this port."
    exit 1
fi

if ! check_port 3000; then
    echo "❌ Port 3000 is already in use. Please stop the process using this port."
    exit 1
fi

# Start both servers
start_backend
sleep 3  # Wait for backend to start

start_frontend
sleep 3  # Wait for frontend to start

echo ""
echo "🎉 POS System is now running!"
echo "📱 Frontend: http://localhost:3000"
echo "🔧 Backend API: http://localhost:8000/api"
echo "📊 Backend Health: http://localhost:8000/api/health"
echo ""
echo "📝 Logs:"
echo "   Backend: tail -f POS-Backend/backend.log"
echo "   Frontend: tail -f POS-Frontend/frontend.log"
echo ""
echo "Press Ctrl+C to stop both servers"

# Wait for user to stop
while true; do
    sleep 1
done 