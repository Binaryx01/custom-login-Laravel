<h1>🔐 Laravel Custom Login (No Scaffolding)</h1>

<p>
  A minimal custom login system built with <strong>Laravel 12</strong> — no starter kits or scaffolding like Breeze or Jetstream.<br>
  Great for beginners who want to understand how authentication works <em>under the hood</em>.
</p>

<hr>

<h2>🖼️ Screenshots</h2>

<p>
  <img src="https://github.com/user-attachments/assets/bf81a636-3e3b-4886-a275-c7daa53b4587" width="100%" alt="Login page">
  <img src="https://github.com/user-attachments/assets/34932cf2-9fd5-423c-ac1b-e7e9a1e49387" width="100%" alt="Login error">
  <img src="https://github.com/user-attachments/assets/c3d3fa74-af0a-4235-a183-eb7872b08ecf" width="100%" alt="Dashboard">
  <img src="https://github.com/user-attachments/assets/ed05af59-cd83-4c94-9f6d-4f60f4fd9ddc" width="100%" alt="Logout">
</p>

<hr>

# Custom Laravel Login System

A lightweight Laravel authentication project built to explore how login and user authentication work beyond prebuilt scaffolding solutions.

Instead of relying on Laravel Breeze or similar starter kits, this project focuses on implementing the authentication workflow manually to gain a deeper understanding of Laravel's authentication system and the components behind it.

## 🎯 Project Goals

The purpose of this project is to understand the fundamentals of authentication in Laravel by working directly with its underlying tools and conventions.

- Understand the login and logout lifecycle.
- Explore user retrieval, password verification, and session management.
- Work with Laravel's authentication features without relying on a complete authentication starter kit.
- Understand how authentication logic integrates with routes, controllers, middleware, and database models.
- Build a foundation for exploring more advanced features, such as role-based access control and multiple authentication guards.

## 🛠️ Tech Stack

- **Framework:** Laravel
- **Language:** PHP
- **Database:** A Laravel-supported relational database configured for the project
- **Dependency Management:** Composer
- **Frontend:** The templates and styling included in this repository

## 🚀 Getting Started

### Prerequisites

Make sure you have the following installed:

- PHP compatible with the Laravel version used by this project
- Composer
- A supported database
- Node.js and npm, if the project requires frontend asset compilation

### 1. Clone the repository

Replace `your-username` with your actual GitHub username.

```bash
git clone https://github.com/your-username/custom-laravel-login.git
cd custom-laravel-login
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Update the database configuration in `.env` to match your local environment:

```dotenv
DB_DATABASE=your_database_name
DB_USERNAME=your_db_user
DB_PASSWORD=your_db_password
```

Create the database before continuing.

### 4. Run database migrations

```bash
php artisan migrate
```

### 5. Start the development server

```bash
php artisan serve
```

Open [http://127.0.0.1:8000](http://127.0.0.1:8000) in your browser.

*Note: These instructions assume the repository contains the required migrations and environment configuration. Follow any additional setup requirements specific to the project.*

## 👤 Creating a Test User

If the application does not provide a registration flow or seed a test account, you can create a user locally using Laravel Tinker.

```bash
php artisan tinker
```

Then execute:

```php
use App\Models\User;
use Illuminate\Support\Facades\Hash;

User::create([
    'name' => 'Test User',
    'email' => 'test@example.com',
    'password' => Hash::make('password123'),
]);
```

Use the credentials below to test the login flow:

- **Email:** `test@example.com`
- **Password:** `password123`

These credentials are intended for local development only. Never use predictable test credentials in a publicly deployed application.

## 💡 Why Build Authentication Manually?

Laravel Breeze and other starter kits provide convenient, well-established authentication scaffolding. They are excellent choices when the goal is to build an application efficiently.

This project takes a different approach: learning by implementation.

Building the authentication flow manually provides an opportunity to investigate:

- **Password verification:** How Laravel verifies stored password hashes.
- **Session handling:** How authenticated sessions are established and terminated.
- **Request validation:** How login input should be validated before processing.
- **Middleware and access control:** How protected routes restrict access to authenticated users.
- **Framework internals:** How Laravel's authentication services, guards, and user providers work together.

The objective is not to replace Laravel's established authentication tools in every application. It is to understand the underlying concepts well enough to make informed architectural decisions when developing real-world software.

## 🔐 Security Considerations

Custom authentication requires careful implementation and testing.

A production-ready authentication system should account for password hashing, session security, CSRF protection, login throttling, input validation, and appropriate authorization controls.

This project should be evaluated according to the security features actually implemented in the current codebase. Features that have not been implemented or tested should not be assumed to be present.

## 📌 Project Status

An educational project focused on understanding Laravel authentication and its underlying mechanisms.

Further improvements may include additional authentication flows, automated tests, and role-based access control.

