# Hostel Management System

A comprehensive Laravel-based hostel management system designed for educational institutions to streamline operations including student management, room allocation, bookings, payments, maintenance requests, and complaints.

## Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Requirements](#requirements)
- [Installation](#installation)
- [Configuration](#configuration)
- [Running the Application](#running-the-application)
- [Project Structure](#project-structure)
- [Database Schema](#database-schema)
- [Default Credentials](#default-credentials)
- [Development Guide](#development-guide)
- [Admin Dashboard](#admin-dashboard)
- [API Endpoints](#api-endpoints)
- [Troubleshooting](#troubleshooting)
- [Performance Tips](#performance-tips)
- [Deployment](#deployment)
- [Support](#support)

## Overview

The Hostel Management System is a full-featured web application built with Laravel and modern frontend tools. It provides:

- **Real-time Dashboard**: Monitor key metrics at a glance
- **Complete CRUD Operations**: Manage students, rooms, bookings, payments, maintenance, complaints, and notices
- **Professional Admin Interface**: Modern sidebar navigation with responsive design
- **Role-based Access Control**: Secure authentication and authorization
- **Advanced Reporting**: Generate occupancy and payment reports
- **Mobile Responsive**: Works seamlessly on all devices

## Features

### Core Functionality

- ✅ **User Management**: Admin and Student roles with secure authentication
- ✅ **Student Management**: Register, edit, and manage student information
- ✅ **Room Management**: Organize rooms by blocks with occupancy tracking
- ✅ **Booking System**: Easy room booking with status tracking
- ✅ **Payment Management**: Track payments, generate receipts, manage late fees
- ✅ **Maintenance Requests**: Submit and track maintenance issues with priority levels
- ✅ **Complaint Management**: File and track complaints with categorization
- ✅ **Notice Board**: Post announcements visible to all students
- ✅ **Reports**: Generate occupancy and payment analytics
- ✅ **Admin Dashboard**: Comprehensive dashboard with statistics and quick actions

### Technical Features

- Modern responsive sidebar navigation
- Gradient stat cards with animations
- Professional UI/UX design
- Role-based middleware protection
- Input validation and error handling
- Database seeders for sample data
- RESTful API architecture

## Requirements

### System Requirements

- **PHP**: 8.2 or higher
- **Composer**: Latest version (for PHP package management)
- **Node.js**: 18.x or higher
- **npm**: 9.x or higher
- **Database**: MySQL 8.0+ or PostgreSQL 12+
- **Web Server**: Apache with mod_rewrite or Nginx

### Verify Your System

```bash
# Check PHP version
php --version

# Check Composer version
composer --version

# Check Node version
node --version

# Check npm version
npm --version
```

## Installation

### Step 1: Navigate to Project Directory

```bash
cd ~/"/hs_ms
```

### Step 2: Install PHP Dependencies

```bash
composer install
```

This will install all required PHP packages including Laravel and its dependencies.

### Step 3: Install Node Dependencies

```bash
npm install
```

This will install Vite and other frontend build tools.

### Step 4: Create Environment File

```bash
cp .env.example .env
```

### Step 5: Generate Application Key

```bash
php artisan key:generate
```

This generates a unique `APP_KEY` for encryption.

### Step 6: Configure Database (See Configuration Section)

## Configuration

### 1. Database Setup

Edit the `.env` file with your database credentials:

```env
# Current setup uses SQLite by default
# To use MySQL, make the following changes:

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hostel_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 2. Create Database (MySQL)

```bash
mysql -u root -p -e "CREATE DATABASE hostel_management;"
```

### 3. Run Database Migrations

```bash
php artisan migrate
```

This creates all necessary database tables.

### 4. Seed Sample Data (Optional)

```bash
php artisan db:seed
```

Or run specific seeders:

```bash
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=BlockSeeder
php artisan db:seed --class=RoomSeeder
```

### 5. Additional Environment Configuration

```env
# App Information
APP_NAME="Hostel Management System"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Mail Configuration (Optional)
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_username
MAIL_PASSWORD=your_password

# Session Configuration
SESSION_DRIVER=cookie
SESSION_LIFETIME=2880
```

## Running the Application

### Terminal 1: Start Laravel Development Server

```bash
php artisan serve
```

Application will be available at `http://localhost:8000`

### Terminal 2: Watch Frontend Assets (Keep Running)

```bash
npm run dev
```

This watches for changes in CSS and JavaScript files and recompiles them automatically.

### Build for Production

```bash
npm run build
```

## Project Structure

```
hs_ms/
├── app/
│   ├── Console/                # Artisan CLI commands
│   ├── Enums/
│   │   ├── BookingStatus.php    # Booking status enum
│   │   ├── PaymentStatus.php    # Payment status enum
│   │   └── RoomStatus.php       # Room status enum
│   ├── Exceptions/
│   │   └── Handler.php          # Global exception handler
│   ├── Http/
│   │   ├── Controllers/         # Request controllers
│   │   ├── Kernel.php          # Middleware configuration
│   │   ├── Middleware/         # Custom middleware
│   │   └── Requests/           # Form validation requests
│   ├── Models/
│   │   ├── User.php            # User model
│   │   ├── Student.php          # Student model
│   │   ├── Room.php            # Room model
│   │   ├── Block.php           # Hostel block model
│   │   ├── Booking.php         # Booking model
│   │   ├── Payment.php         # Payment model
│   │   ├── MaintenanceRequest.php
│   │   ├── Notice.php          # Notice model
│   │   └── Complaint.php       # Complaint model
│   ├── Providers/              # Service providers
│   └── Services/
│       ├── BookingService.php   # Booking business logic
│       └── PaymentService.php   # Payment business logic
├── bootstrap/                   # Framework bootstrapping
├── config/                      # Configuration files
│   ├── app.php                 # Application config
│   ├── auth.php                # Authentication config
│   ├── database.php            # Database config
│   ├── hostel.php              # Hostel-specific config
│   ├── logging.php             # Logging config
│   ├── session.php             # Session config
│   └── view.php                # View config
├── database/
│   ├── migrations/             # Database structure migrations
│   │   ├── *_create_users_table.php
│   │   ├── *_create_blocks_table.php
│   │   ├── *_create_rooms_table.php
│   │   ├── *_create_students_table.php
│   │   ├── *_create_bookings_table.php
│   │   ├── *_create_payments_table.php
│   │   ├── *_create_maintenance_requests_table.php
│   │   ├── *_create_notices_table.php
│   │   └── *_create_complaints_table.php
│   └── seeders/                # Database seeders
│       ├── AdminSeeder.php
│       ├── BlockSeeder.php
│       ├── RoomSeeder.php
│       └── DatabaseSeeder.php
├── public/
│   ├── index.php               # Application entry point
│   ├── build/                  # Compiled assets
│   ├── robots.txt
│   └── hot                     # Vite hot reload file
├── resources/
│   ├── css/
│   │   └── app.css             # Main stylesheet
│   ├── js/
│   │   ├── app.js              # Main JavaScript
│   │   └── bootstrap.js        # Bootstrap script
│   └── views/
│       ├── layouts/
│       │   └── admin.blade.php  # Admin layout with sidebar
│       ├── admin/
│       │   └── dashboard.blade.php  # Admin dashboard
│       ├── auth/               # Authentication views
│       └── ...                 # Other views
├── routes/
│   ├── api.php                 # API routes
│   ├── console.php             # Console routes
│   └── web.php                 # Web routes
├── storage/                    # File storage
│   ├── framework/              # Cache and sessions
│   └── logs/                   # Application logs
├── vendor/                     # Composer dependencies
├── .env.example                # Example environment file
├── .gitignore                  # Git ignore rules
├── artisan                     # Artisan CLI (php artisan)
├── composer.json               # PHP dependencies
├── composer.lock               # Locked dependency versions
├── package.json                # Node dependencies
├── vite.config.js              # Vite configuration
└── README.md                   # This file
```

## Database Schema

### Key Tables

**users** - Application users

- id, name, email, password, created_at, updated_at

**students** - Student information

- id, user_id, student_id, phone, block_id, room_id, admission_date, status

**blocks** - Hostel blocks

- id, name, capacity, description, created_at, updated_at

**rooms** - Individual rooms

- id, block_id, room_number, capacity, status, occupied_count

**bookings** - Room bookings

- id, student_id, room_id, booking_date, status, check_in_date, check_out_date

**payments** - Payment records

- id, student_id, amount, payment_date, status, type, description

**maintenance_requests** - Maintenance tickets

- id, room_id, title, description, priority, status, reported_date, resolved_date

**notices** - Announcements

- id, title, content, published_date, created_at, updated_at

**complaints** - Student complaints

- id, student_id, category, title, description, status, complaint_date

## Default Credentials

### Admin Account

After running seeders, use:

- **Email**: <admin@hostel.com>
- **Password**: password

⚠️ **IMPORTANT**: Change these credentials immediately in production!

To change admin password:

```bash
php artisan tinker
# Then in tinker shell:
User::first()->update(['password' => bcrypt('new_password')])
exit
```

## Development Guide

### Creating a New Model with Migration

```bash
php artisan make:model YourModel -m
```

### Creating a New Controller

```bash
php artisan make:controller Admin/YourController
php artisan make:controller Api/YourController --api
```

### Creating a New Service Class

Services hold business logic. Create a file in `app/Services/YourService.php`:

```php
namespace App\Services;

class YourService {
    public function yourMethod() {
        // Business logic here
    }
}
```

### Running Migrations

```bash
# Run all migrations
php artisan migrate

# Rollback last batch
php artisan migrate:rollback

# Refresh database (careful!)
php artisan migrate:refresh

# Restart with seeders
php artisan migrate:refresh --seed
```

### Database Tinker Shell

Interactive shell to test queries:

```bash
php artisan tinker

# Example queries
User::all()
Student::count()
Room::where('status', 'available')->get()
```

Press `exit` to quit.

## Admin Dashboard

The modern admin dashboard includes:

### Statistics Section

- Total Students: Monitor total student enrollment
- Available Rooms: Track available room count
- Pending Payments: See outstanding payment count
- Total Revenue: View total accumulated revenue

### Data Tables

- **Recent Bookings**: Latest 5 bookings with status
- **Pending Maintenance**: Active maintenance requests
- **Recent Complaints**: Latest student complaints
- **Quick Actions**: One-click access to common operations

### Features

- Responsive design works on mobile, tablet, and desktop
- Smooth animations and hover effects
- Color-coded status badges
- Quick navigation to all features

## API Endpoints

All admin endpoints are protected by authentication middleware.

### Admin Routes Structure

```
/admin/dashboard          - GET   Dashboard overview

/admin/students          - GET   List students
/admin/students          - POST  Create student
/admin/students/{id}     - GET   View student
/admin/students/{id}     - PUT   Update student
/admin/students/{id}     - DELETE Delete student

/admin/rooms             - GET   List rooms
/admin/rooms             - POST  Create room
/admin/rooms/available   - GET   Available rooms only
/admin/rooms/{id}        - GET   View room
/admin/rooms/{id}        - PUT   Update room
/admin/rooms/{id}        - DELETE Delete room

/admin/bookings          - GET   List bookings
/admin/bookings          - POST  Create booking
/admin/bookings/{id}     - GET   View booking
/admin/bookings/{id}     - PUT   Update booking
/admin/bookings/{id}     - DELETE Delete booking

/admin/payments          - GET   List payments
/admin/payments/pending  - GET   Pending payments
/admin/payments/overdue  - GET   Overdue payments
/admin/payments          - POST  Create payment
/admin/payments/{id}     - GET   View payment
/admin/payments/{id}     - PUT   Update payment

/admin/maintenance       - GET   List requests
/admin/maintenance/pending    - GET   Pending requests
/admin/maintenance/in_progress - GET   In-progress requests

/admin/notices           - GET   List notices
/admin/notices           - POST  Create notice
/admin/notices/{id}      - DELETE Delete notice

/admin/complaints        - GET   List complaints
/admin/complaints/pending - GET   Pending complaints

/admin/reports/occupancy - GET   Occupancy report
/admin/reports/payments  - GET   Payment report
```

## Troubleshooting

### Issue: "Class not found" Error

**Solution**: Regenerate autoloader

```bash
composer dump-autoload
```

### Issue: "SQLSTATE[HY000]" Database Connection Error

**Solutions**:

1. Check if MySQL is running
2. Verify credentials in `.env`
3. Ensure database exists
4. Check port number (default 3306)

### Issue: Assets Not Loading (404 errors for CSS/JS)

**Solutions**:

1. Ensure Vite is running: `npm run dev`
2. Rebuild assets: `npm run build`
3. Clear cache: `php artisan cache:clear`

### Issue: "Property does not exist" Error

**Solution**: Check model relationships and database structure:

```bash
php artisan migrate:refresh --seed
```

### Issue: Port 8000 Already in Use

**Solution**: Use different port:

```bash
php artisan serve --port=8080
```

### Issue: "No Key File" Encryption Error

**Solution**: Generate key:

```bash
php artisan key:generate
```

### Issue: View Not Found

**Solution**: Verify Blade template syntax in `resources/views/`

### Issue: Permission Denied Errors

**Solution**: Fix permissions:

```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

## Performance Tips

### Production Optimization

```bash
# Cache all configurations
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views (optional)
php artisan view:cache

# Optimize autoloader
composer install --optimize-autoloader --no-dev
```

### Database Optimization

- Add indexes to frequently queried columns
- Use eager loading to avoid N+1 queries
- Archive old payment records periodically

### Asset Optimization

```bash
# Minify and optimize assets
npm run build
```

### Clear Caches

```bash
php artisan optimize:clear
# Or individually:
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear
```

## Deployment

### Hosting Requirements

- PHP 8.2+ with required extensions
- Composer installed
- MySQL/PostgreSQL database
- SSH access
- At least 512MB RAM

### Deployment Steps

1. **Clone repository**

   ```bash
   git clone <repo-url> /var/www/hostel-management
   cd /var/www/hostel-management
   ```

2. **Install dependencies**

   ```bash
   composer install --no-dev --optimize-autoloader
   npm install && npm run build
   ```

3. **Configure environment**

   ```bash
   cp .env.example .env
   # Edit .env with production values
   php artisan key:generate
   ```

4. **Setup database**

   ```bash
   php artisan migrate --force
   php artisan db:seed
   ```

5. **Set permissions**

   ```bash
   chown -R www-data:www-data /var/www/hostel-management
   chmod -R 775 storage/ bootstrap/cache/
   ```

6. **Configure web server** (Nginx example)

   ```nginx
   server {
       listen 80;
       server_name yourdomain.com;
       root /var/www/hostel-management/public;

       add_header X-Frame-Options "SAMEORIGIN";
       add_header X-Content-Type-Options "nosniff";

       index index.php;

       charset utf-8;

       location / {
           try_files $uri $uri/ /index.php?$query_string;
       }

       location ~ \.php$ {
           fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
           fastcgi_index index.php;
           fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
           include fastcgi_params;
       }
   }
   ```

7. **Setup SSL** (recommended with Let's Encrypt)

   ```bash
   sudo certbot certonly --webroot -w /var/www/hostel-management/public -d yourdomain.com
   ```

## Support

### Getting Help

1. **Check Documentation**: Review inline code comments
2. **Laravel Docs**: <https://laravel.com/docs>
3. **Vite Guide**: <https://vitejs.dev>
4. **Bootstrap 5**: <https://getbootstrap.com/docs/5.0/>

### Common Resources

- Laravel Configuration: `config/` directory
- Database Queries: Check migrations and seeders in `database/`
- Frontend Code: Check `resources/` directory
- Routes: See `routes/web.php`

### Reporting Issues

Include:

- PHP and Laravel versions
- Steps to reproduce
- Error message and stack trace
- Database configuration (without passwords)

## Version Information

- **Version**: 1.0.0
- **Release Date**: March 2026
- **Last Updated**: March 20, 2026
- **Laravel Version**: 11.x
- **Node Version**: 18.x+

---

**Maintained with ❤️ for hostel management**
