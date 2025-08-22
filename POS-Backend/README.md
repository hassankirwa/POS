<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Restaurant POS System - Laravel Backend

A comprehensive Point of Sale (POS) system built with Laravel 12, specifically designed for restaurants. This backend API provides complete functionality for managing menu items, processing orders, handling payments (including M-Pesa), and generating analytics.

## Features

### 🍽️ Restaurant-Specific
- **Menu Management**: Categories (Appetizers, Main Courses, Desserts, Beverages, etc.)
- **Food Items**: Complete product management with descriptions, pricing, and stock tracking
- **Kitchen Integration**: Order management for food preparation
- **Table Management**: Support for dine-in, takeaway, and delivery orders

### 💳 Payment Processing
- **Multiple Payment Methods**: Cash, Card, M-Pesa, Bank Transfer
- **M-Pesa Integration**: STK Push, payment confirmation, callbacks
- **Split Payments**: Support for multiple payment methods per order
- **Receipt Generation**: Customizable receipt templates

### 👥 User Management
- **Role-Based Access**: Super Admin, Admin, Manager, Cashier
- **Authentication**: Laravel Sanctum with session management
- **Permissions**: Granular permission system for different operations

### 📊 Analytics & Reporting
- **Sales Reports**: Daily, weekly, monthly sales analytics
- **Product Analytics**: Best-selling items, profit margins
- **Inventory Reports**: Stock levels, low stock alerts
- **Payment Analytics**: Payment method breakdown

### ⚙️ System Management
- **Business Settings**: Restaurant information, tax rates, currency
- **Receipt Customization**: Logo, header/footer text, layout options
- **Theme Settings**: UI customization and branding
- **Notification System**: Email alerts, low stock notifications

## Installation

### Prerequisites
- PHP 8.2 or higher
- Composer
- MySQL 8.0 or higher
- Node.js (for asset compilation)

### Setup Steps

1. **Clone the repository**
```bash
git clone <repository-url>
cd POS-Backend
```

2. **Install dependencies**
```bash
composer install
npm install
```

3. **Environment configuration**
   - Copy the provided `.env` content (see below)
   - Update database credentials
   - Configure M-Pesa settings if needed

4. **Generate application key**
```bash
php artisan key:generate
```

5. **Run migrations and seeders**
```bash
php artisan migrate --seed
```

6. **Create storage symlink**
```bash
php artisan storage:link
```

7. **Start the development server**
```bash
php artisan serve
```

## Environment Configuration

Create a `.env` file with the following configuration:

```env
APP_NAME="Restaurant POS System"
APP_ENV=local
APP_KEY=base64:your-app-key-here
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simple-posdb
DB_USERNAME=root
DB_PASSWORD=

# M-Pesa Configuration (Kenya)
MPESA_CONSUMER_KEY=your-mpesa-consumer-key
MPESA_CONSUMER_SECRET=your-mpesa-consumer-secret
MPESA_SHORTCODE=174379
MPESA_PASSKEY=your-mpesa-passkey
MPESA_CALLBACK_URL=https://yourdomain.com/api/payments/mpesa/callback
MPESA_ENVIRONMENT=sandbox

# Additional configurations...
```

## Default Login Credentials

After running the seeders, you can login with these accounts:

| Role | Username | Password | Description |
|------|----------|----------|-------------|
| Super Admin | `admin` | `password123` | Full system access |
| Manager | `manager` | `password123` | Store management |
| Cashier | `cashier1` | `password123` | Sales processing |

## API Documentation

### Base URL
```
http://localhost:8000/api
```

### Authentication
All protected endpoints require authentication using Laravel Sanctum. Include the bearer token in the Authorization header:

```
Authorization: Bearer your-token-here
```

### Key Endpoints

#### Authentication
```http
POST /api/auth/login
POST /api/auth/logout
GET /api/auth/user
POST /api/auth/refresh
```

#### Menu Categories
```http
GET /api/categories
POST /api/categories
PUT /api/categories/{id}
DELETE /api/categories/{id}
```

#### Food Products
```http
GET /api/products
POST /api/products
PUT /api/products/{id}
DELETE /api/products/{id}
GET /api/products/low-stock
GET /api/products/popular
```

#### Orders & Sales
```http
GET /api/orders
POST /api/orders
PUT /api/orders/{id}/status
POST /api/orders/{id}/refund
```

#### Payments
```http
POST /api/payments/cash
POST /api/payments/mpesa
GET /api/payments/mpesa/{id}/status
```

#### Analytics
```http
GET /api/analytics/dashboard
GET /api/analytics/sales
GET /api/analytics/products
```

### Sample API Requests

#### Login
```http
POST /api/auth/login
Content-Type: application/json

{
    "username": "admin",
    "password": "password123"
}
```

#### Create Menu Item
```http
POST /api/products
Authorization: Bearer your-token
Content-Type: application/json

{
    "name": "Grilled Chicken Breast",
    "description": "Marinated chicken breast grilled to perfection",
    "category_id": 3,
    "price": 1300.00,
    "cost_price": 650.00,
    "stock_quantity": 30,
    "unit": "portion",
    "tags": "chicken,grilled,healthy,protein"
}
```

#### Create Order
```http
POST /api/orders
Authorization: Bearer your-token
Content-Type: application/json

{
    "customer_name": "John Doe",
    "order_type": "dine_in",
    "items": [
        {
            "product_id": 1,
            "quantity": 2,
            "unit_price": 1300.00
        },
        {
            "product_id": 5,
            "quantity": 1,
            "unit_price": 250.00
        }
    ],
    "payment_method": "cash",
    "cash_received": 3000.00
}
```

## Database Schema

The system includes comprehensive database tables:

### Core Tables
- `categories` - Menu categories (Appetizers, Main Courses, etc.)
- `products` - Food items and beverages
- `admin_users` - System users with roles
- `orders` - Customer orders
- `order_items` - Individual items in orders
- `payment_transactions` - Payment records

### Configuration Tables
- `business_settings` - Restaurant settings
- `receipt_settings` - Receipt customization
- `theme_settings` - UI configuration
- `notification_settings` - Alert preferences

### Analytics Tables
- `daily_sales_summary` - Aggregated daily sales
- `product_analytics` - Product performance metrics

## Sample Data

The system comes with sample restaurant data:

### Menu Categories
- Appetizers (Wings, Samosas, etc.)
- Main Courses (Beef Stew, Chicken Tikka, etc.)
- Grilled Items (BBQ Ribs, Grilled Fish, etc.)
- Beverages (Coffee, Juices, Beer, etc.)
- Desserts (Cake, Ice Cream, etc.)

### Sample Menu Items
- Chicken Wings (6pcs) - KSh 850
- Beef Stew with Ugali - KSh 1,200
- Grilled Salmon - KSh 2,200
- Cappuccino - KSh 250
- Chocolate Cake Slice - KSh 450

## Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Database Operations
```bash
# Reset database
php artisan migrate:fresh --seed

# Create new migration
php artisan make:migration create_new_table

# Create new model
php artisan make:model ModelName -mcr
```

## Production Deployment

1. **Environment Setup**
   - Set `APP_ENV=production`
   - Set `APP_DEBUG=false`
   - Configure proper database credentials
   - Set up SSL certificates

2. **Optimize Performance**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
composer install --optimize-autoloader --no-dev
```

3. **Security**
   - Configure proper file permissions
   - Set up firewall rules
   - Regular security updates
   - Backup strategies

## Support

For support and questions:
- Check the API documentation
- Review the sample data and endpoints
- Examine the model relationships and business logic

## License

This project is licensed under the MIT License.
