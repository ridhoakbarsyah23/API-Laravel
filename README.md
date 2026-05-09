# API Laravel

REST API project built using Laravel framework with authentication, CRUD functionality, MySQL database integration, and secure API access.

This project is suitable for backend services, mobile applications, frontend SPA integrations, and third-party API consumption.


# Features

* RESTful API Architecture
* Laravel Authentication
* CRUD API Endpoint
* MySQL Database Integration
* JSON Response Format
* API Validation
* Middleware Authentication
* Secure API Access
* Environment Configuration
* Clean Project Structure

# Tech Stack

## Backend

* PHP
* Laravel
* MySQL
* Composer

## API Tools

* Postman
* JSON
* Bearer Token Authentication

# Installation

## 1. Clone Repository
git clone https://github.com/ridhoakbarsyah23/API-Laravel.git

## 2. Masuk ke Folder Project
cd API-Laravel

# Laravel Setup

## 1. Install Dependency
composer install

# Database Configuration

Edit file `.env`
env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=api_laravel
DB_USERNAME=root
DB_PASSWORD=

# Migration
Run migration database:

php artisan migrate

Jika menggunakan seeder: (Opsional)

php artisan db:seed

# Run Laravel Server
php artisan serve

Server running on:

http://127.0.0.1:8000

# API Authentication

Project menggunakan Bearer Token Authentication.

Contoh header request:

Authorization: Bearer YOUR_TOKEN


# Testing API

Gunakan aplikasi berikut untuk testing API:

* Postman

env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

LOG_CHANNEL=stack

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=jwt-api
DB_USERNAME=root
DB_PASSWORD=

# Screenshots

# Generate Token
![Generate Token](screenshots/generate-token.png)

# Products API Response
![API Response](screenshots/products.png)

# Author

## Ridho Akbarsyah