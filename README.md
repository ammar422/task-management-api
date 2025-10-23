# Task Management API

A robust Laravel-based Task Management REST API with authentication, role-based access control, audit logging, and email notifications.

## 📋 Table of Contents

- [Features](#-features)
- [Tech Stack](#-tech-stack)
- [Requirements](#-requirements)
- [Quick Start](#-quick-start)
- [Installation](#-installation)
- [API Documentation](#-api-documentation)
- [API Endpoints](#-api-endpoints)
- [Testing](#-testing)
- [Deployment](#-deployment)
- [Contributing](#-contributing)

## 🚀 Features

- **🔐 JWT Authentication** with role-based access (Admin/User)
- **📝 Task CRUD Operations** with advanced filtering and search
- **📊 Audit Logging** for all create/update/delete actions
- **📧 Email Notifications** for task creation and completion
- **🔍 Full-Text Search** on task titles and descriptions
- **📚 Comprehensive API Documentation** with Swagger
- **🏗️ Modular Architecture** using nwidart/laravel-modules
- **⏰ Queue-based Email System** for better performance
- **🗑️ Soft Deletes** with restoration capabilities
- **📄 Pagination & Sorting** on all list endpoints
- **🧪 Comprehensive Testing** with 75%+ coverage

## 🛠️ Tech Stack

- **Backend Framework**: Laravel 10+
- **Authentication**: JWT (tymon/jwt-auth)
- **Database**: MySQL/PostgreSQL/SQLite
- **API Documentation**: L5-Swagger
- **Modules**: nwidart/laravel-modules
- **Testing**: Pest PHP
- **Queue**: Database driver
- **Mail**: Laravel Mail (log driver for development)

## 📋 Requirements

- PHP 8.1 or higher
- Composer
- MySQL 5.7+ / PostgreSQL 9.5+ / SQLite 3.8.8+
- Node.js (optional, for frontend development)

## ⚡ Quick Start

### Prerequisites Check
```bash
php --version      # Should be 8.1+
composer --version # Composer should be installed
mysql --version    # MySQL should be installed (or other database)
```

### 1. Clone Repository
```bash
git clone <your-repository-url>
cd task-management-api
```

### 2. Install Dependencies
```bash
composer install
```

### 3. Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Database Configuration
Edit `.env` file with your database credentials:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 5. Database Setup
```bash
# Create database (MySQL example)
mysql -u root -p -e "CREATE DATABASE task_management;"

# Run migrations and seeders
php artisan migrate
php artisan db:seed
```

### 6. Generate JWT Secret
```bash
php artisan jwt:secret
```

### 7. Generate Swagger Documentation
```bash
php artisan l5-swagger:generate
```

### 8. Start Development Server
```bash
php artisan serve
```

### 9. Start Queue Worker (for emails)
```bash
# In a new terminal window
php artisan queue:work
```

### 10. Access the Application
- **API Server**: http://localhost:8000
- **Swagger Documentation**: http://localhost:8000/api/documentation

## 🔧 Installation (Detailed)

### Step 1: Environment Configuration

Create your `.env` file:

```env
APP_NAME="Task Management API"
APP_ENV=local
APP_KEY=base64:...
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management
DB_USERNAME=root
DB_PASSWORD=

# Mail Configuration (Development)
MAIL_MAILER=log
MAIL_HOST=127.0.0.1
MAIL_PORT=2525
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="noreply@taskmanager.com"
MAIL_FROM_NAME="Task Management System"

# Queue Configuration
QUEUE_CONNECTION=database

# JWT Configuration
JWT_SECRET=your-jwt-secret-here
```

### Step 2: Database Setup

**For MySQL:**
```sql
CREATE DATABASE task_management;
CREATE USER 'task_user'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON task_management.* TO 'task_user'@'localhost';
FLUSH PRIVILEGES;
```

**For SQLite:**
```env
DB_CONNECTION=sqlite
DB_DATABASE=/absolute/path/to/database.sqlite
```

```bash
touch database/database.sqlite
```

### Step 3: Run Migrations and Seeders
```bash
# Run migrations
php artisan migrate

# Seed database with sample data
php artisan db:seed

# Or run specific seeders
php artisan db:seed --class=UserSeeder
php artisan db:seed --class=TaskSeeder
```

### Step 4: Verify Installation
```bash
# Check application key
php artisan key:generate

# Check JWT secret
php artisan jwt:secret

# Generate Swagger docs
php artisan l5-swagger:generate

# Test the application
php artisan route:list
```

## 🔐 Authentication

### Default Users
The system comes with pre-seeded users:

| Email | Password | Role | Access |
|-------|----------|------|---------|
| `admin@example.com` | `password` | Admin | Full system access |
| `user@example.com` | `password` | User | Own tasks only |

### Login Endpoint
```http
POST /api/auth/login
Content-Type: application/json

{
    "email": "admin@example.com",
    "password": "password"
}
```

**Response:**
```json
{
    "success": true,
    "message": "Login successful",
    "data": {
        "access_token": "eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9...",
        "token_type": "bearer",
        "data": {
            "id": "550e8400-e29b-41d4-a716-446655440000",
            "name": "Admin User",
            "email": "admin@example.com",
            "role": "admin"
        }
    }
}
```

### Using the Token
Include the JWT token in subsequent requests:
```http
Authorization: Bearer your-jwt-token-here
```

## 📚 API Documentation

### Access Swagger UI
After starting the server, visit:
```
http://localhost:8000/api/documentation
```

The Swagger UI provides:
- Interactive API documentation
- Request/response schemas
- Authentication testing
- Direct API calls from the browser

## 📡 API Endpoints

### Authentication Endpoints
| Method | Endpoint | Description | Access |
|--------|----------|-------------|---------|
| `POST` | `/api/auth/login` | User login | Public |
| `POST` | `/api/auth/logout` | User logout | Authenticated |
| `GET` | `/api/auth/me` | Get current user | Authenticated |
| `POST` | `/api/auth/refresh` | Refresh token | Authenticated |

### User Management (Admin Only)
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/admin/users` | List all users |
| `POST` | `/api/admin/users` | Create user |
| `GET` | `/api/admin/users/{id}` | Get user details |
| `PUT` | `/api/admin/users/{id}` | Update user |
| `DELETE` | `/api/admin/users/{id}` | Soft delete user |
| `GET` | `/api/admin/users/trashed` | List trashed users |
| `POST` | `/api/admin/users/{id}/restore` | Restore user |
| `DELETE` | `/api/admin/users/{id}/force` | Permanently delete user |

### Task Management - User Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/user/tasks` | List user's tasks |
| `POST` | `/api/user/tasks` | Create task |
| `GET` | `/api/user/tasks/{id}` | Get task details |
| `PUT` | `/api/user/tasks/{id}` | Update task |
| `DELETE` | `/api/user/tasks/{id}` | Delete task |
| `PATCH` | `/api/user/tasks/{id}/done` | Mark task as done |

### Task Management - Admin Endpoints
| Method | Endpoint | Description |
|--------|----------|-------------|
| `GET` | `/api/admin/tasks` | List all tasks |
| `GET` | `/api/admin/tasks/{id}` | Get any task details |
| `DELETE` | `/api/admin/tasks/{id}` | Delete any task |

### Audit Logs
| Method | Endpoint | Description | Access |
|--------|----------|-------------|---------|
| `GET` | `/api/user/audit-logs` | Get user's audit logs | User |
| `GET` | `/api/admin/audit-logs` | Get all audit logs | Admin |
| `GET` | `/api/admin/audit-logs/entity/{entity}/{id}` | Get entity logs | Admin |
| `GET` | `/api/admin/audit-logs/recent` | Get recent activity | Admin |

## 🔍 Filtering & Search

### Task Filters
**Available query parameters for `/api/user/tasks` and `/api/admin/tasks`:**
- `status` - Filter by status: `pending`, `in_progress`, `done`
- `priority` - Filter by priority: `low`, `medium`, `high`
- `from_date` - Start date for due date range (format: Y-m-d)
- `to_date` - End date for due date range (format: Y-m-d)
- `search` - Full-text search in title and description
- `per_page` - Items per page (default: 10)

**Examples:**
```bash
# Get completed tasks
GET /api/user/tasks?status=done

# Get high priority tasks due next week
GET /api/user/tasks?priority=high&from_date=2024-01-01&to_date=2024-01-07

# Search for tasks containing "meeting"
GET /api/user/tasks?search=meeting

# Get 20 tasks per page
GET /api/user/tasks?per_page=20
```

### User Filters (Admin Only)
- `role` - Filter by role: `admin`, `user`
- `search` - Search in user names

### Audit Log Filters
- `action` - Filter by action: `created`, `updated`, `deleted`, `completed`
- `entity` - Filter by entity: `Task`, `User`
- `user_id` - Filter by user ID
- `date_from` - Start date for logs
- `date_to` - End date for logs

## 📧 Notifications

The system automatically sends email notifications for:

1. **Task Creation** - When a new task is created
2. **Task Completion** - When a task is marked as "done"

### Email Configuration
By default, emails are logged to storage. To send actual emails:

1. Update `.env` with your SMTP settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
MAIL_ENCRYPTION=tls
```

2. Ensure queue worker is running:
```bash
php artisan queue:work
```

## 🗃️ Database Schema

### Users Table
```sql
id (UUID) - Primary Key
name (string)
email (string) - Unique
password (string)
role (enum: admin, user)
deleted_at (timestamp) - Soft delete
created_at (timestamp)
updated_at (timestamp)
```

### Tasks Table
```sql
id (UUID) - Primary Key
title (string)
description (text) - Nullable
status (enum: pending, in_progress, done)
priority (enum: low, medium, high)
due_date (date)
user_id (UUID) - Foreign Key to users
deleted_at (timestamp) - Soft delete
created_at (timestamp)
updated_at (timestamp)

Indexes: (status, priority), (due_date), fulltext(title, description)
```

### Audit Logs Table
```sql
id (UUID) - Primary Key
user_id (UUID) - Foreign Key to users
action (string) - created, updated, deleted
entity (string) - Task, User
entity_id (UUID)
changes (json) - Nullable
deleted_at (timestamp) - Soft delete
created_at (timestamp)
updated_at (timestamp)

Indexes: (entity, entity_id), (created_at)
```

## 🔒 Role-Based Access Control

### Admin Role
- ✅ Manage all users (CRUD operations)
- ✅ View and manage all tasks
- ✅ Access all audit logs
- ✅ Restore soft-deleted users
- ✅ Permanently delete users

### User Role
- ✅ Manage only own tasks
- ✅ View only own audit logs
- ❌ Cannot access admin endpoints
- ❌ Cannot view other users' tasks
- ❌ Cannot manage users

## 🧪 Testing

### Running Tests
```bash
# Run all tests
./vendor/bin/pest

# Run tests with coverage
./vendor/bin/pest --coverage

# Run specific test groups
./vendor/bin/pest --group=auth
./vendor/bin/pest --group=tasks

# Run specific module tests
./vendor/bin/pest modules/Users/Tests
./vendor/bin/pest modules/Tasks/Tests

# Generate HTML coverage report
./vendor/bin/pest --coverage-html coverage-report
```

### Test Coverage
The test suite covers:
- ✅ Authentication (login, logout, token refresh)
- ✅ User management (admin operations)
- ✅ Task CRUD operations
- ✅ Role-based access control
- ✅ Filtering and search functionality
- ✅ Audit logging
- ✅ Email notifications
- ✅ Error handling and validation

**Current Coverage: 75%+**

### Test Data
Tests use Laravel Factories to generate:
- User factories with admin/user roles
- Task factories with various statuses and priorities
- Audit log entries for all actions

## 🚀 Deployment

### Production Environment Setup

1. **Environment Configuration**
```env
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

# Database
DB_CONNECTION=mysql
DB_HOST=production-db-host
DB_PORT=3306
DB_DATABASE=production_db
DB_USERNAME=production_user
DB_PASSWORD=strong_password

# Mail (Production)
MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email@domain.com
MAIL_PASSWORD=your-email-password
MAIL_ENCRYPTION=tls

# Queue
QUEUE_CONNECTION=database
```

2. **Optimization Commands**
```bash
# Cache configuration
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize
php artisan optimize

# Generate Swagger docs
php artisan l5-swagger:generate
```

3. **Queue Worker Setup**
For production, set up a supervised queue worker:

**Supervisor Configuration** (`/etc/supervisor/conf.d/laravel-worker.conf`):
```ini
[program:laravel-worker]
process_name=%(program_name)s_%(process_num)02d
command=php /path/to/your/project/artisan queue:work --sleep=3 --tries=3 --max-time=3600
autostart=true
autorestart=true
stopasgroup=true
killasgroup=true
user=www-data
numprocs=2
redirect_stderr=true
stdout_logfile=/path/to/your/project/storage/logs/worker.log
stopwaitsecs=3600
```

### Docker Deployment (Optional)

Create a `docker-compose.yml`:
```yaml
version: '3.8'
services:
  app:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: task-management-app
    restart: unless-stopped
    working_dir: /var/www
    volumes:
      - .:/var/www
    environment:
      - APP_ENV=production
      - APP_DEBUG=false
    depends_on:
      - database
      - redis

  database:
    image: mysql:8.0
    container_name: task-management-db
    restart: unless-stopped
    environment:
      MYSQL_DATABASE: task_management
      MYSQL_ROOT_PASSWORD: rootpassword
    volumes:
      - dbdata:/var/lib/mysql

  redis:
    image: redis:alpine
    container_name: task-management-redis
    restart: unless-stopped

  queue:
    build:
      context: .
      dockerfile: Dockerfile
    container_name: task-management-queue
    restart: unless-stopped
    working_dir: /var/www
    command: php artisan queue:work --sleep=3 --tries=3
    volumes:
      - .:/var/www
    depends_on:
      - app
      - redis

volumes:
  dbdata:
```

## 🐛 Troubleshooting

### Common Issues

1. **JWT Token Errors**
```bash
# Regenerate JWT secret
php artisan jwt:secret

# Clear configuration cache
php artisan config:clear
```

2. **Queue Not Processing**
```bash
# Restart queue worker
php artisan queue:restart

# Check failed jobs
php artisan queue:failed

# Retry failed jobs
php artisan queue:retry all
```

3. **Swagger Documentation Not Generating**
```bash
# Clear all caches
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Regenerate docs
php artisan l5-swagger:generate
```

4. **Permission Issues**
```bash
# Fix storage permissions
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

## 🤝 Contributing

1. **Fork the repository**
2. **Create a feature branch**
```bash
git checkout -b feature/amazing-feature
```
3. **Commit your changes**
```bash
git commit -m 'Add some amazing feature'
```
4. **Push to the branch**
```bash
git push origin feature/amazing-feature
```
5. **Open a Pull Request**

### Development Guidelines
- Follow PSR-12 coding standards
- Write tests for new features
- Update API documentation
- Use meaningful commit messages
- Ensure all tests pass before submitting PR

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👥 Author

**Ammar Samir**

- GitHub: [@ammarsamir](https://github.com/ammarsamir)
- Email: ammar.samir@example.com

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The web framework used
- [JWT Auth for Laravel](https://github.com/tymondesigns/jwt-auth) - JWT authentication
- [L5-Swagger](https://github.com/DarkaOnLine/L5-Swagger) - API documentation
- [nwidart/laravel-modules](https://github.com/nWidart/laravel-modules) - Modular architecture
- [Pest PHP](https://pestphp.com) - Testing framework

---

## 📞 Support

If you encounter any issues or have questions:

1. Check the [Troubleshooting](#-troubleshooting) section
2. Review the [API Documentation](http://localhost:8000/api/documentation)
3. Create an issue on GitHub
4. Contact the maintainer

---

**Happy Coding!** 🚀