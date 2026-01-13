# Blue Sky Parachute CMS

A comprehensive Content Management System built with Laravel 11 and Filament 3 for managing the Blue Sky Parachute skydiving company website.

## Features

- **Company Information Management** - Manage company details, contact info, and social media links
- **Services Management** - Organize and manage parachute packages with categories, pricing, and descriptions
- **Team Members** - Showcase your instructors and staff with profiles and photos
- **Gallery Management** - Organize photos into categories for your skydiving experiences
- **Testimonials** - Display customer reviews and ratings
- **Bookings System** - Manage customer reservations with status tracking
- **Blog/News** - Publish articles and company updates with categories
- **FAQ Management** - Organize frequently asked questions by categories
- **Multi-Role Authentication** - Role-based access control with Super Admin, Admin, Editor, and Viewer roles
- **Media Library** - Integrated media management using Spatie Media Library
- **Dashboard Widgets** - Real-time statistics and insights

## Tech Stack

- **Laravel 11** - PHP framework
- **Filament 3** - Admin panel builder
- **SQLite** - Database (for development)
- **Spatie Laravel Permission** - Role and permission management
- **Spatie Media Library** - File and image management
- **Filament Shield** - Permission management UI
- **Livewire** - Dynamic interfaces

## Requirements

- PHP 8.3 or higher
- Composer
- SQLite3 PHP extension
- PHP extensions: xml, curl, mbstring, zip, gd, intl

## Installation

### 1. Clone or Setup Project

The project is already initialized in this directory.

### 2. Install Dependencies (if needed)

```bash
composer install
```

### 3. Environment Configuration

The `.env` file is already configured for SQLite. Key configurations:

```env
APP_NAME="Blue Sky Parachute CMS"
DB_CONNECTION=sqlite
```

### 4. Database Setup

The SQLite database is already created and migrated. To reset and reseed:

```bash
php artisan migrate:fresh --seed
```

This will create all tables and populate them with demo data.

### 5. Default Admin Account

**Email:** admin@blueskyparachute.com  
**Password:** password

## User Roles

### Super Admin
- Full access to all features
- Manage roles and permissions
- Access to system settings

### Admin
- Manage all content
- No access to system settings or role management
- Full CRUD on services, bookings, posts, etc.

### Editor
- Create and edit content
- Cannot delete records
- Access to services, team, gallery, testimonials, posts, and FAQs

### Viewer
- Read-only access to all content
- Cannot create, edit, or delete

## Running the Application

### Development Server

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

Admin panel: `http://localhost:8000/admin`

### Custom Port

```bash
php artisan serve --port=8001
```

## Project Structure

```
blueskyparachute-cms/
├── app/
│   ├── Enums/
│   │   └── BookingStatus.php          # Booking status enum
│   ├── Filament/
│   │   ├── Resources/                  # All Filament resources
│   │   ├── Widgets/                    # Dashboard widgets
│   │   └── Pages/                      # Custom Filament pages
│   ├── Models/                         # Eloquent models
│   └── Providers/
│       └── Filament/
│           └── AdminPanelProvider.php  # Filament configuration
├── database/
│   ├── migrations/                     # Database migrations
│   ├── seeders/                        # Database seeders
│   │   ├── RoleAndPermissionSeeder.php
│   │   └── DemoDataSeeder.php
│   └── database.sqlite                 # SQLite database file
└── README.md
```

## Available Resources

### Content Management
- Company Settings
- Service Categories
- Services
- Team Members
- Gallery Categories
- Gallery Images
- Testimonials
- Bookings
- Post Categories
- Posts
- FAQ Categories
- FAQs

### System
- Users
- Roles & Permissions (via Filament Shield)

## Dashboard Widgets

- **Booking Stats Overview** - Today's bookings, monthly bookings, pending and confirmed counts
- **Latest Bookings Table** - Recent booking records with quick view

## Database Schema

### Main Tables

- `users` - Admin users with roles
- `company_settings` - Company information
- `service_categories` - Service categorization
- `services` - Parachute packages and offerings
- `team_members` - Staff and instructors
- `gallery_categories` - Photo album categories
- `gallery_images` - Image gallery
- `testimonials` - Customer reviews
- `bookings` - Customer reservations
- `post_categories` - Blog categories
- `posts` - Blog articles
- `faq_categories` - FAQ groupings
- `faqs` - Frequently asked questions

### Permission Tables
- `roles` - User roles
- `permissions` - System permissions
- `role_has_permissions` - Role-permission assignments
- `model_has_roles` - User-role assignments

### Media Table
- `media` - File and image storage (Spatie Media Library)

## Customization

### Adding New Fields

1. Create migration:
```bash
php artisan make:migration add_field_to_table
```

2. Update the model's `$fillable` array

3. Update the Filament resource form and table

### Adding New Resources

```bash
php artisan make:filament-resource ModelName --generate
```

### Creating Widgets

```bash
php artisan make:filament-widget WidgetName --stats-overview
php artisan make:filament-widget WidgetName --table
```

## Common Commands

### Clear All Caches
```bash
php artisan optimize:clear
```

### Regenerate Permissions
```bash
php artisan db:seed --class=RoleAndPermissionSeeder
```

### Regenerate Demo Data
```bash
php artisan db:seed --class=DemoDataSeeder
```

### Full Reset
```bash
php artisan migrate:fresh --seed
```

## Troubleshooting

### Login Issues

If you encounter "Method Not Allowed" errors on login:

```bash
php artisan livewire:publish --assets
php artisan optimize:clear
```

### Permission Denied

If you get permission errors, ensure the database file is writable:

```bash
chmod 664 database/database.sqlite
chmod 775 database/
```

### Missing Styles/Assets

Publish Filament assets:

```bash
php artisan filament:assets
```

## Production Deployment

For production use, consider:

1. **Switch to MySQL/PostgreSQL**
   - Update `.env` with production database credentials
   - Run migrations on production database

2. **Optimize for Production**
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

3. **Set Up File Storage**
   - Configure proper disk storage in `config/filesystems.php`
   - Set up cloud storage (S3, DigitalOcean Spaces, etc.)

4. **Security**
   - Change all default passwords
   - Use strong `APP_KEY`
   - Enable HTTPS
   - Configure CORS properly

5. **Environment**
```env
APP_ENV=production
APP_DEBUG=false
```

## Support & Documentation

- **Laravel Documentation:** https://laravel.com/docs
- **Filament Documentation:** https://filamentphp.com/docs
- **Spatie Permission:** https://spatie.be/docs/laravel-permission
- **Spatie Media Library:** https://spatie.be/docs/laravel-medialibrary

## License

This project is proprietary software developed for Blue Sky Parachute.

## Credits

Developed with:
- Laravel Framework
- Filament Admin Panel
- Spatie Packages
