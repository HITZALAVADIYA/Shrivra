# Event Management System

A modern event management application built with **Laravel 12** and **Tailwind CSS**. This system allows users to create, manage, and join events with comprehensive admin controls and real-time analytics.

## Features

### 👥 User Management
- User registration and authentication
- Role-based access control (Admin, User)
- Profile management and settings
- Password reset functionality
- Email notification preferences
- User status management (Active/Inactive)

### 📅 Event Management
- Create and manage events with detailed information
- Event categories and location-based organization
- Geographic coordinates (latitude/longitude) for events
- Unique event join codes for participants
- Event date and time scheduling
- Event participant management

### 📊 Admin Dashboard
- Comprehensive analytics and reporting
- Event management (CRUD operations)
- User management and admin controls
- Real-time event participant tracking
- CSV export functionality for reports
- Platform control and user administration

### 🎯 Participant Features
- Browse available events
- Join events using unique codes
- View joined events
- Track event details and participants
- Event filtering and search

## Requirements

- **PHP**: 8.2 or higher
- **Composer**: Latest version
- **Node.js**: 16+ with npm
- **Database**: SQLite (default) or MySQL/PostgreSQL
- **Web Server**: Apache/Nginx with PHP support

## Installation

### 1. Clone the Repository
```bash
cd event-management
```

### 2. Install Dependencies

#### PHP Dependencies
```bash
composer install
```

#### Frontend Dependencies
```bash
npm install
```

### 3. Environment Configuration

Copy the example environment file:
```bash
cp .env.example .env
```

Generate application key:
```bash
php artisan key:generate
```

### 4. Database Setup

Create and run migrations:
```bash
php artisan migrate --force
```

Optionally seed the database with sample data:
```bash
php artisan db:seed
```

### 5. Build Assets

Build frontend assets:
```bash
npm run build
```

## Running the Application

### Development Mode

Run all services concurrently (Server, Queue, Logs, Vite):
```bash
composer run dev
```

This command starts:
- Laravel development server on `http://localhost:8000`
- Queue listener for background jobs
- Application logs viewer
- Vite dev server for hot module reloading

### Production Build

Build optimized assets:
```bash
npm run build
```

Start the server:
```bash
php artisan serve
```

## Configuration

### Environment Variables

Key configuration in `.env`:

```env
# Application
APP_NAME=Event Management
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database
DB_CONNECTION=sqlite
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=event_management
# DB_USERNAME=root
# DB_PASSWORD=

# Cache & Session
CACHE_STORE=database
SESSION_DRIVER=database
SESSION_LIFETIME=120

# Queue
QUEUE_CONNECTION=database

# Mail (currently set to log for development)
MAIL_MAILER=log
```

### Database Connection

**SQLite (Default):**
```env
DB_CONNECTION=sqlite
```

**MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=event_management
DB_USERNAME=root
DB_PASSWORD=your_password
```

## Project Structure

```
event-management/
├── app/
│   ├── Http/
│   │   ├── Controllers/     # Application controllers
│   │   └── Middleware/      # HTTP middleware
│   ├── Models/              # Database models
│   │   ├── Event.php
│   │   └── User.php
│   ├── Policies/            # Authorization policies
│   └── Providers/           # Service providers
├── config/                  # Configuration files
├── database/
│   ├── factories/           # Model factories for testing
│   ├── migrations/          # Database migrations
│   └── seeders/             # Database seeders
├── public/                  # Public assets (index.php)
├── resources/
│   ├── css/                 # Tailwind CSS files
│   ├── js/                  # JavaScript/Alpine.js files
│   └── views/               # Blade templates
├── routes/
│   ├── web.php             # Web routes
│   └── api.php             # API routes
├── storage/                 # Logs, cache, uploads
├── tests/                   # PHPUnit tests
├── vendor/                  # Composer dependencies
├── composer.json            # PHP dependencies
├── package.json             # Node dependencies
├── vite.config.js          # Vite bundler config
└── tailwind.config.js      # Tailwind CSS config
```

## Database Schema

### Users Table
- `id` - Primary key
- `name` - User's full name
- `email` - Unique email address
- `password` - Hashed password
- `role` - User role (admin, user)
- `status` - Account status (active, inactive)
- `email_notifications` - Email notification preference
- `email_verified_at` - Email verification timestamp
- `created_at`, `updated_at` - Timestamps

### Events Table
- `id` - Primary key
- `title` - Event title
- `description` - Event description
- `manager_id` - User ID of event creator (FK)
- `unique_code` - Join code for participants
- `category` - Event category
- `location` - Event location name
- `latitude` - Geographic latitude
- `longitude` - Geographic longitude
- `event_date` - Event date
- `event_time` - Event time
- `created_at`, `updated_at` - Timestamps

### Event_User Table (Pivot)
- `event_id` - Event ID (FK)
- `user_id` - User ID (FK)
- `created_at`, `updated_at` - Timestamps

## Core Controllers

### AuthController
Handles authentication, user profiles, and account management:
- Login/Register
- Password reset
- Profile management
- Settings

### EventController
Manages event operations:
- List events
- Create, update, delete events
- Join events
- Analytics and reporting
- Participant management

### PlatformController
Admin platform controls:
- User management (create, edit, delete)
- Admin user management
- User status toggling

### AdminReportController
Reporting and analytics:
- Event filtering
- CSV export functionality

## API Routes

Available API endpoints are documented in `/api-docs` view.

### Authentication
```
POST    /login              - User login
POST    /register           - User registration
POST    /logout             - User logout
POST    /password/email     - Send password reset link
```

### Events
```
GET     /events             - List all events
GET     /events/joined      - List user's joined events
GET     /events/{id}        - View event details
POST    /event/join         - Join event with code
```

### Admin
```
GET     /admin/dashboard    - Admin dashboard
GET     /admin/event/add    - Create event form
POST    /admin/event        - Store new event
PUT     /admin/event/{id}   - Update event
DELETE  /admin/event/{id}   - Delete event
```

## Testing

Run all tests:
```bash
composer run test
```

Run specific test file:
```bash
php artisan test tests/Feature/EventControllerTest.php
```

## Frontend Technologies

- **Tailwind CSS 4.0** - Utility-first CSS framework
- **Vite 7.0** - Next-generation frontend tooling
- **Alpine.js** - Lightweight JavaScript framework
- **Axios** - HTTP client for AJAX requests

## Development Tools

- **Laravel Sail** - Docker environment for development
- **Laravel Pint** - Code style formatter
- **Laravel Pail** - Log viewer
- **PHPUnit** - PHP testing framework
- **Faker** - Fake data generation
- **Concurrently** - Run multiple commands

## Common Commands

| Command | Purpose |
|---------|---------|
| `php artisan serve` | Start development server |
| `php artisan migrate` | Run database migrations |
| `php artisan tinker` | Interactive shell |
| `php artisan cache:clear` | Clear application cache |
| `npm run dev` | Start Vite dev server |
| `npm run build` | Build production assets |
| `composer run dev` | Run full development environment |

## Troubleshooting

### Database Connection Issues
- Ensure `.env` has correct database configuration
- For SQLite, verify the database file exists in `database/` directory
- Run `php artisan migrate --force` to create tables

### Permission Errors
```bash
chmod -R 777 storage bootstrap/cache
```

### Missing Dependencies
```bash
composer install
npm install
```

### Clear All Caches
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear
```

## Performance Optimization

For production deployment:

1. **Build optimized assets:**
   ```bash
   npm run build
   ```

2. **Cache configuration:**
   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```

3. **Enable query optimization:**
   - Configure database connection appropriately
   - Use eager loading with `with()` to prevent N+1 queries

4. **Set environment to production:**
   ```env
   APP_ENV=production
   APP_DEBUG=false
   ```

## Security

- CSRF protection enabled on all POST/PUT/DELETE routes
- Password hashing with bcrypt (12 rounds by default)
- Secure session handling via database
- Authorization policies for resource access
- Email verification support

## Future Enhancements

- Real-time event notifications
- Advanced event filtering and search
- Event attendance tracking
- Rating and review system
- Email notification integration
- Mobile application

## License

The Event Management System is open-source software licensed under the [MIT license](LICENSE).

## Support

For issues, bugs, or feature requests, please create an issue in the project repository.

---

**Last Updated:** May 2026  
**Version:** 1.0.0
