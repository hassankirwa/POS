@echo off
echo 🚀 Starting POS System Development Environment...

REM Check if Laravel backend directory exists
if not exist "POS-Backend" (
    echo ❌ POS-Backend directory not found!
    pause
    exit /b 1
)

REM Check if Next.js frontend directory exists
if not exist "POS-Frontend" (
    echo ❌ POS-Frontend directory not found!
    pause
    exit /b 1
)

echo 📦 Setting up Laravel Backend...
cd POS-Backend

REM Check if .env exists, if not create from example
if not exist ".env" (
    echo ⚠️  .env file not found. Creating from .env.example...
    if exist ".env.example" (
        copy .env.example .env
        echo ✅ .env file created
    ) else (
        echo ❌ .env.example not found. Please set up backend manually.
        pause
        exit /b 1
    )
)

REM Check if vendor directory exists
if not exist "vendor" (
    echo 📥 Installing Composer dependencies...
    composer install
    if errorlevel 1 (
        echo ❌ Failed to install Composer dependencies
        pause
        exit /b 1
    )
)

REM Generate application key if it doesn't exist
php artisan key:generate --force
if errorlevel 1 (
    echo ❌ Failed to generate application key
    pause
    exit /b 1
)

REM Check if database exists and run migrations
php artisan migrate --force
if errorlevel 1 (
    echo ⚠️  Database migrations failed. Continuing anyway...
)

echo ✅ Backend setup complete

REM Go back to root directory
cd ..

echo 🎨 Setting up Next.js Frontend...
cd POS-Frontend

REM Check if node_modules exists
if not exist "node_modules" (
    echo 📥 Installing Node.js dependencies...
    npm install
    if errorlevel 1 (
        echo ❌ Failed to install Node.js dependencies
        pause
        exit /b 1
    )
)

REM Create .env.local if it doesn't exist
if not exist ".env.local" (
    echo ⚠️  .env.local not found. Creating with default values...
    (
        echo # Backend API Configuration
        echo NEXT_PUBLIC_API_URL=http://localhost:8000/api
        echo.
        echo # App Configuration
        echo NEXT_PUBLIC_APP_NAME="POS System"
        echo NEXT_PUBLIC_APP_VERSION="1.0.0"
    ) > .env.local
    echo ✅ .env.local created
)

cd ..

echo.
echo 🎉 Setup complete! Starting servers...
echo.

REM Start backend server
echo 📦 Starting Laravel Backend on http://localhost:8000
start "Laravel Backend" cmd /k "cd POS-Backend && php artisan serve"

REM Wait a moment for backend to start
timeout /t 3 /nobreak >nul

REM Start frontend server
echo 🎨 Starting Next.js Frontend on http://localhost:3000
start "Next.js Frontend" cmd /k "cd POS-Frontend && npm run dev"

echo.
echo 🎉 POS System is now running!
echo 📱 Frontend: http://localhost:3000
echo 🔧 Backend API: http://localhost:8000/api
echo 📊 Backend Health: http://localhost:8000/api/health
echo.
echo ✅ Both servers are running in separate windows
echo ❌ Close the command windows to stop the servers
echo.
pause 