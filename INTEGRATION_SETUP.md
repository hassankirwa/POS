# POS System Integration Setup Guide

This guide explains how to set up and run the integrated POS system with Laravel backend and Next.js frontend.

## Prerequisites

- **PHP 8.1+** with Composer
- **Node.js 18+** with npm/pnpm
- **MySQL** or **SQLite** database
- **Git**

## Backend Setup (Laravel)

### 1. Navigate to Backend Directory
```bash
cd POS-Backend
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Configuration
```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Configure Database
Edit the `.env` file with your database credentials:

```env
# For MySQL
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pos_system
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Or for SQLite (simpler for development)
DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite
```

For SQLite, create the database file:
```bash
touch database/database.sqlite
```

### 5. Run Migrations and Seeders
```bash
# Run database migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 6. Configure Laravel Sanctum (API Authentication)
```bash
# Publish Sanctum configuration
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"

# Update .env for API settings
echo "SANCTUM_STATEFUL_DOMAINS=localhost:3000" >> .env
```

### 7. Start the Backend Server
```bash
php artisan serve
```

The backend will be available at `http://localhost:8000`

## Frontend Setup (Next.js)

### 1. Navigate to Frontend Directory
```bash
cd POS-Frontend
```

### 2. Install Dependencies
```bash
npm install
# or
pnpm install
```

### 3. Environment Configuration
Create a `.env.local` file in the frontend root:

```env
# Backend API Configuration
NEXT_PUBLIC_API_URL=http://localhost:8000/api

# App Configuration
NEXT_PUBLIC_APP_NAME="POS System"
NEXT_PUBLIC_APP_VERSION="1.0.0"
```

### 4. Start the Frontend Development Server
```bash
npm run dev
# or
pnpm dev
```

The frontend will be available at `http://localhost:3000`

## Integration Features

### ✅ Implemented Features

1. **API Client** (`/lib/api.ts`)
   - Complete TypeScript API client for Laravel backend
   - Authentication with JWT tokens
   - Error handling and response formatting
   - Full CRUD operations for products, categories, orders

2. **Authentication Context** (`/context/auth-context.tsx`)
   - User login/logout functionality
   - Token management
   - Authentication state management

3. **Products Context** (`/context/products-context.tsx`)
   - Dynamic product loading from API
   - Real-time search functionality
   - Category filtering
   - Product management

4. **Order Context** (`/context/order-context.tsx`)
   - Order creation with API
   - Payment processing (Cash, Card, M-Pesa)
   - Order status management

5. **Updated Components**
   - Product grid with API data
   - Category sidebar with dynamic categories
   - Error handling and loading states

### 🔗 API Endpoints Integration

#### Authentication
- `POST /api/auth/login` - User login
- `POST /api/auth/logout` - User logout
- `GET /api/auth/user` - Get current user

#### Products
- `GET /api/products` - List products with pagination
- `GET /api/products/{id}` - Get single product
- `GET /api/search/products` - Search products
- `GET /api/barcode/product/{barcode}` - Find by barcode

#### Categories
- `GET /api/categories` - List all categories
- `GET /api/categories/{id}/products` - Get category products

#### Orders
- `POST /api/orders` - Create new order
- `GET /api/orders` - List orders
- `GET /api/orders/{id}` - Get single order
- `PUT /api/orders/{id}/status` - Update order status

#### Payments
- `POST /api/payments/cash` - Process cash payment
- `POST /api/payments/card` - Process card payment
- `POST /api/payments/mpesa` - Initiate M-Pesa payment
- `GET /api/payments/mpesa/{id}/status` - Check M-Pesa status

## Testing the Integration

### 1. Start Both Servers
Ensure both backend (port 8000) and frontend (port 3000) are running.

### 2. Test API Connection
Visit `http://localhost:3000` and check:
- Products load from backend
- Categories display correctly
- Search functionality works
- Adding products to cart functions

### 3. Test Order Flow
1. Add products to cart
2. Go to checkout
3. Create an order (should call backend API)
4. Process payment (should update backend)

### 4. Monitor API Calls
- Open browser developer tools
- Check Network tab for API calls to localhost:8000
- Verify responses are successful (200 status codes)

## Troubleshooting

### Common Issues

1. **CORS Errors**
   - Ensure Laravel CORS is configured properly
   - Check `config/cors.php` in backend
   - Verify frontend URL is in allowed origins

2. **Authentication Issues**
   - Ensure Sanctum is configured correctly
   - Check token storage in browser localStorage
   - Verify API routes are protected with `auth:sanctum`

3. **Database Connection**
   - Verify database credentials in `.env`
   - Ensure database exists and is accessible
   - Run migrations if tables don't exist

4. **Frontend API Calls Failing**
   - Check `NEXT_PUBLIC_API_URL` in `.env.local`
   - Verify backend server is running on correct port
   - Check browser console for error messages

### Debug Commands

```bash
# Backend
php artisan route:list  # List all API routes
php artisan tinker      # Interactive PHP shell
php artisan log:clear   # Clear application logs

# Frontend
npm run build          # Test production build
npm run lint           # Check for code issues
```

## Production Deployment

### Backend (Laravel)
1. Set `APP_ENV=production` in `.env`
2. Run `composer install --optimize-autoloader --no-dev`
3. Run `php artisan config:cache`
4. Set up proper web server (Apache/Nginx)

### Frontend (Next.js)
1. Run `npm run build`
2. Deploy to Vercel, Netlify, or custom server
3. Update API URL to production backend

## Security Considerations

1. **Environment Variables**: Never commit `.env` files
2. **API Keys**: Use secure environment variables for sensitive data
3. **CORS**: Configure strict CORS policies for production
4. **Authentication**: Implement proper token expiration and refresh
5. **Validation**: Ensure all user inputs are validated on backend

## Support

For issues with integration:
1. Check the console logs in both frontend and backend
2. Verify API endpoints are working with tools like Postman
3. Ensure all environment variables are correctly set
4. Check that database migrations have run successfully

The system is now fully integrated and ready for development and testing! 