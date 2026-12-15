<h1 align="center"> 
  TsekQR 
  <br>
  <sub><em>(/ˈtʃɛk.ər/ (CHEK-er) or /tʃɛk ˌkjuːˈɑːr/ (CHEK kyoo-AHR)</em></sub>
</h1>

<p align="center"> Web-based Vehicle Registration and Monitoring System using QR Codes </p>

<p align="center"> 
  <img src="https://img.shields.io/badge/Laravel-13.17-FF2D20?logo=laravel&logoColor=white">
  <img src="https://img.shields.io/badge/PHP-8.5.12-777BB4?logo=php&logoColor=white">
  <img src="https://img.shields.io/badge/Livewire-4.1-FB70A9?logo=livewire&logoColor=white">
  <img src="https://img.shields.io/badge/Tailwind_CSS-4-06B6D4?logo=tailwindcss&logoColor=white">
  <br>
  <img src="https://img.shields.io/badge/SQL_Server-Express-CC2927?logo=microsoftsqlserver&logoColor=white">
  <img src="https://img.shields.io/badge/Status-In_Development-yellow">

</p>

## Overview

<p>
  A web-based campus vehicle registration and monitoring system that uses QR codes
  to help administrators approve registrations and security personnel verify vehicles
  and drivers at the campus entrance.
</p>

The system allows administrators to approve vehicle registrations, security officers to verify vehicles and authorized drivers, and registered users to manage their vehicle information.

> **Note:** Docker support is planned for a future update. The current setup uses local PHP, SQL Server, Node.js, and npm.


## Local Setup Guide

Follow these steps when setting up the project on a new computer.

### 1. Install the required software

Install the following first:

- PHP 8.5
- Composer
- Node.js and npm
- SQL Server Express
- SQL Server Management Studio (SSMS)
- Microsoft ODBC Driver 18 for SQL Server
- Git

### 2. Clone the repository

```powershell
git clone https://github.com/pancitkarton/TsekQR.git
cd vehicle (o kung ano man name nyan sayo)
```

Run the remaining commands in the folder containing the `artisan` and `composer.json` files. If the Laravel application is inside an additional folder, enter that folder first.

### 3. Install project dependencies

```powershell
composer install
npm install
```

### 4. Create the local environment file

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Never copy another developer's `.env` file. Each computer should have its own database credentials and mail settings.

### 5. Create the SQL Server database

In SSMS, create a database named:

```text
vehicle_registration_db
```

Then update the database section of `.env` with the local SQL Server credentials:

```env
DB_CONNECTION=sqlsrv
DB_HOST=127.0.0.1
DB_PORT=1433
DB_DATABASE=vehicle_registration_db
DB_USERNAME=your_sql_username
DB_PASSWORD=your_sql_password
```

The exact username and password depend on each developer's local SQL Server setup.

### Email activation setup

For local testing or a presentation, use Laravel's log mailer in your own `.env` file:

```env
MAIL_MAILER=log
APP_URL=http://127.0.0.1:8000
```

With this setting, Laravel does not send an email. Instead, it writes the complete activation email and link to:

```text
storage/logs/laravel.log
```

Open that file after registering and copy the activation link into your browser. This is useful for testing, but users will not receive emails in their inboxes. For real email delivery, configure an SMTP provider such as Gmail using a Google App Password, then change back to `MAIL_MAILER=smtp`. Never commit `.env` or share mail passwords. After changing `.env`, run `php artisan optimize:clear`.


### 6. Create the tables and demo data

```powershell
php artisan optimize:clear
php artisan migrate
php artisan db:seed
php artisan storage:link
```

The seeder creates demo administrator, security officer, vehicle-owner, vehicle, document, access-log, and temporary-pass records.


### 7. Start the application

Open two terminals in the Laravel folder.

Terminal 1:

```powershell
php artisan serve
```

Terminal 2:

```powershell
npm run dev
```

Open the address shown by Laravel, usually:

```text
http://127.0.0.1:8000
```

### 8. Test the main workflow

1. Sign in using a seeded account from `database/seeders/DatabaseSeeder.php`.
2. Open the administrator dashboard and review pending vehicle applications.
3. Open an application, check the uploaded OR/CR, enter its expiration date, and approve it.
4. Sign in as a security officer and test QR scanning and entry/exit recording.
5. Sign in as a vehicle owner and check vehicles, documents, QR codes, and access history.


