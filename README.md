# Laravel Authentication Project

A complete Laravel application with authentication system including user registration, login, logout, and protected dashboard.

## Features

- ✅ User Registration
- ✅ User Login/Logout
- ✅ Password Hashing
- ✅ Session Management
- ✅ Protected Routes (Dashboard)
- ✅ CSRF Protection
- ✅ Form Validation
- ✅ Modern UI with Tailwind CSS
- ✅ SQLite Database (easy setup)

## Project Structure

```
auth-app/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── Auth/
│   │       │   ├── LoginController.php
│   │       │   └── RegisterController.php
│   │       └── DashboardController.php
│   └── Models/
│       └── User.php
├── database/
│   ├── migrations/
│   │   └── 2024_01_01_000000_create_users_table.php
│   └── database.sqlite
├── resources/
│   └── views/
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       ├── dashboard.blade.php
│       └── welcome.blade.php
├── routes/
│   └── web.php
├── .env
└── composer.json
```

## Setup Instructions

### Prerequisites
- PHP 8.2 or higher
- Composer
- SQLite3

### Installation Steps

1. **Install Dependencies**
   ```bash
   cd auth-app
   composer install
   ```

2. **Generate Application Key**
   ```bash
   php artisan key:generate
   ```

3. **Run Migrations**
   ```bash
   php artisan migrate
   ```

4. **Start Development Server**
   ```bash
   php artisan serve
   ```

5. **Access the Application**
   Open your browser and visit: `http://localhost:8000`

## Routes

| Method | URI | Action | Description |
|--------|-----|--------|-------------|
| GET | / | Welcome page | Homepage |
| GET | /login | Show login form | Login page |
| POST | /login | Process login | Authenticate user |
| GET | /register | Show registration form | Registration page |
| POST | /register | Process registration | Create new user |
| POST | /logout | Process logout | Logout user |
| GET | /dashboard | Show dashboard | Protected dashboard (requires auth) |

## Authentication Flow

### Registration
1. User visits `/register`
2. Fills out the form (name, email, password, password confirmation)
3. Form validates the input
4. Password is hashed using bcrypt
5. User is created in the database
6. User is automatically logged in
7. Redirected to `/dashboard`

### Login
1. User visits `/login`
2. Enters email and password
3. Credentials are validated
4. Session is created
5. Redirected to `/dashboard`

### Protected Routes
- Routes in the `auth` middleware group require authentication
- Unauthenticated users are redirected to `/login`
- Example: `/dashboard` requires authentication

## Database Schema

### Users Table
```sql
- id (primary key)
- name (string)
- email (unique, string)
- email_verified_at (timestamp, nullable)
- password (hashed, string)
- remember_token (string)
- created_at (timestamp)
- updated_at (timestamp)
```

## Security Features

- **Password Hashing**: All passwords are hashed using bcrypt
- **CSRF Protection**: All forms include CSRF tokens
- **Session Management**: Secure session handling
- **Input Validation**: All user inputs are validated
- **SQL Injection Prevention**: Eloquent ORM protects against SQL injection
- **XSS Protection**: Blade templates escape output by default

## Customization

### Change Database
To use MySQL or PostgreSQL instead of SQLite, update the `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Add Email Verification
To add email verification, you can use Laravel Breeze or implement it manually:
```bash
composer require laravel/breeze --dev
php artisan breeze:install
```

## Testing the Application

### Create a Test User
```bash
php artisan tinker
```

Then run:
```php
User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => bcrypt('password123')
]);
```

### Test Login
1. Visit `http://localhost:8000/login`
2. Email: `test@example.com`
3. Password: `password123`

## Troubleshooting

### Permission Issues
If you encounter permission errors:
```bash
chmod -R 775 storage bootstrap/cache
```

### Database Issues
If migrations fail:
```bash
php artisan migrate:fresh
```

### Clear Cache
If you make changes and they don't reflect:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## Technologies Used

- **Laravel 11**: PHP Framework
- **PHP 8.3**: Server-side language
- **SQLite**: Database
- **Tailwind CSS**: Frontend styling
- **Blade**: Template engine

## Next Steps

Consider adding these features:
- [ ] Email verification
- [ ] Password reset functionality
- [ ] Remember me functionality (already in code)
- [ ] Social authentication (Google, Facebook, etc.)
- [ ] Two-factor authentication
- [ ] User profile management
- [ ] Admin panel

## License

This project is open-source and available under the MIT License.
