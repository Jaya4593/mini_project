# User Auth System (PHP + MySQL)

## Abstract
A simple, production-ready user authentication module built with PHP (PDO) and MySQL. It supports user registration with email OTP verification, login, logout, password reset via secure token links, and a user dashboard to manage profile, change password, and delete account. Emails are sent using PHPMailer over SMTP.

## Requirements
- PHP 7.4+ with extensions: PDO, pdo_mysql, mbstring
- MySQL 5.7+ / MariaDB
- Composer (for PHP dependencies)
- SMTP account (e.g., Gmail App Password) for sending emails
- Optional: XAMPP or similar local stack (Apache + MySQL)

## Tech Stack
- PHP (OOP) with PDO prepared statements
- MySQL schema in `database.sql`
- PHPMailer (`phpmailer/phpmailer` ^7.0)
- Minimal HTML/CSS/JS frontend (no framework)

## Features / Uses
- Email-based account verification (OTP)
- Secure login/logout with sessions
- Forgot password with time-bound token links
- Dashboard: view/update profile, change password
- Account deletion (with password confirmation)

Common uses:
- Bootstrap authentication for a new PHP project
- Learning reference for secure PHP auth patterns
- Drop-in module for small apps that need email verification and password reset

## Problem Solved
- Verifies ownership of email before login
- Safely handles password reset with expiring tokens
- Protects credentials using password hashing and prepared statements
- Provides basic account lifecycle management (update, change password, delete)

## Skills Demonstrated
- PHP OOP design (service class `UserAuth`)
- PDO prepared statements and error handling
- Password hashing (`password_hash`, `password_verify`)
- Session management and route protection
- SMTP email delivery with PHPMailer
- Input validation (basic client-side checks)

## Project Structure (high-level)
- `config/database.php` — PDO connection
- `config/mail_config.php` — PHPMailer SMTP setup
- `includes/functions.php` — `UserAuth` class (core logic)
- `includes/session.php` — session helpers
- `login.php`, `register.php`, `verify_otp.php`, `forgot_password.php`, `reset_password.php`, `dashboard.php`
- `database.sql` — schema for `users` and `password_resets`

## Setup
1) Clone or copy the project into your web root (e.g., `C:/xampp/htdocs/user_auth_system`).

2) Install dependencies:
```bash
composer install
```

3) Create database and tables:
- Open your MySQL client (phpMyAdmin or CLI)
- Run the SQL in `database.sql`

4) Configure database connection:
- Edit `config/database.php` with your MySQL credentials
  - Default assumes `root` with no password on `localhost`

5) Configure SMTP for email (OTP and reset links):
- Edit `config/mail_config.php`
  - Set `Username` to your email and `Password` to your SMTP/App Password
  - For Gmail, create an App Password and use it here
  - Update `setFrom(...)` to your address/name

6) Start services:
- Start Apache and MySQL (e.g., via XAMPP Control Panel)

## Run Commands
- Install PHP dependencies:
```bash
composer install
```

- Access the app in your browser:
```
http://localhost/user_auth_system/login.php
```

- Register a new account, check your email for OTP, verify, then log in.

## Notes
- Replace all placeholder SMTP credentials before use. Do NOT commit secrets.
- The reset link base URL is configured in `includes/functions.php` (see `$reset_link`). Adjust host/path if your environment differs.
- For production: use HTTPS, secure session settings, stronger password policy, rate limiting, CSRF tokens, and environment-based configuration.
