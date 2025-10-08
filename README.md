<p align="center"> <a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a> </p> <p align="center"> <a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a> <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a> <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a> <a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a> </p>
Overview

This Laravel project allows users to register, log in, and submit applications with multiple file uploads (images & PDFs). Submitted applications are stored in the database and emailed to the admin with a PDF summary.

Features

User registration and login.

Submit applications via AJAX (Fetch API) without page reload.

Application form includes:

Contact Email

Contact Phone (international format)

Date of Birth

Gender

Country

Comments

Multiple file uploads (images & PDFs)

Validation on the server for all inputs and files.

Saves uploaded files and application data in the database.

Sends email to the admin including:

Uploaded files as attachments

PDF document containing all submitted application data

Clean code using Service classes for business logic.

🛠 Installation

Clone the repository

git clone <your-repo-url>
cd taskaravel


Install dependencies

composer install


Configure environment

cp .env.example .env


Edit .env and set your database and mail credentials:

APP_NAME=Taskaravel
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=taskaravel
DB_USERNAME=root
DB_PASSWORD=

MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=your-email@gmail.com
MAIL_FROM_NAME="Taskaravel"


Run migrations

php artisan migrate


Serve the application

php artisan serve


Open the project in your browser at: http://localhost:8000.

📝 Usage

Register a new user via /register.

Log in via /login.

Navigate to /applications to submit a new application.

Fill out the form and attach multiple files.

On successful submission:

Application data is stored in the database.

Files are saved in storage/app/public/applications.

Admin receives an email with files attached and a PDF summary.

🗂 Project Structure
app/
 ├─ Http/
 │   ├─ Controllers/
 │   │   ├─ AuthController.php
 │   │   └─ ApplicationController.php
 │   └─ Requests/ (optional FormRequest validation)
 ├─ Models/
 │   ├─ User.php
 │   ├─ Application.php
 │   └─ ApplicationFile.php
 └─ Services/
     └─ ApplicationService.php

resources/views/
 ├─ layouts/
 │   └─ app.blade.php
 ├─ auth/
 │   ├─ register.blade.php
 │   └─ login.blade.php
 └─ applications/
     └─ create.blade.php

🧪 Technologies

Laravel 12

MySQL for database

Bootstrap 5 for styling

Fetch API for AJAX requests

Service classes for clean architecture

PHP 8.1+
