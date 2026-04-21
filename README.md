# Blog API

A simple REST API built with Laravel for managing blog posts.

## Features
- CRUD operations for posts  
- SQLite database (configurable)  
- Eloquent ORM  
- Request validation & error handling  

## Tech Stack
- PHP 8.3+  
- Laravel 13  
- SQLite  

## Setup
```bash
git clone https://github.com/yourusername/blog-api.git
cd blog-api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

## API Endpoints
- GET /api/posts  
- GET /api/posts/{id}  
- POST /api/posts  
- PUT /api/posts/{id}  
- DELETE /api/posts/{id}  

## Run Tests
```bash
php artisan test
```
