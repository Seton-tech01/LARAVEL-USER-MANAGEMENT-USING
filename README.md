# User Management System (Laravel)

A secure and scalable **User Management System** built with **Laravel**, designed for managing staff accounts, authentication, authorization, and role-based access control.

## Features

* User Authentication
* Role-Based Access Control (RBAC)
* Staff Management
* Secure Login System
* OTP Verification
* Password Encryption
* Access Restriction by Role
* Profile Management
* Secure API Endpoints
* Input Validations

## Roles

The system supports multiple access levels:

* **Super Admin**

  * Full access to all system resources
  * Can manage all users and roles

* **Admin**

  * Can manage staff accounts
  * Limited administrative privileges

* **Staff**

  * Restricted access based on assigned permissions

## Built With

* **Laravel**
* **PHP**
* **MySQL**
* **Composer**
* **Blade / API Architecture**
* **Bootstrap / Tailwind CSS** *(depending on what you used)*

## Installation Guide

### 1. Clone the Repository

```bash
git clone https://github.com/yourusername/user-management-system-laravel.git
cd user-management-system-laravel
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Create Environment File

```bash
cp .env.example .env
```

If you're using Windows:

```bash
copy .env.example .env
```

### 4. Configure Environment Variables

Update your `.env` file with your database credentials:

```env
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

### 5. Generate Application Key

```bash
php artisan key:generate
```

### 6. Run Migrations

```bash
php artisan migrate
```

### 7. Start Development Server

```bash
php artisan serve
```

Visit:

```bash
http://127.0.0.1:8000
```

---

## Project Structure

```plaintext
app/
routes/
database/
resources/
public/
config/
```

## Security Features

* Password hashing
* Input sanitization
* Role authorization checks
* Token-based authentication *(if applicable)*
* OTP expiration handling

## API Endpoints *(if applicable)*

| Method | Endpoint    | Description |
| ------ | ----------- | ----------- |
| POST   | /login      | User login  |
| POST   | /register   | Create user |
| GET    | /users      | Fetch users |
| PUT    | /users/{id} | Update user |
| DELETE | /users/{id} | Delete user |

## Future Improvements

* Email notifications
* Two-factor authentication
* Audit logs
* Activity tracking
* Dashboard analytics

## Author

**Seton Emmanuel**

GitHub: https://github.com/Seton-tech01

## License

This project is licensed for educational and development purposes.
