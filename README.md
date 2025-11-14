# NGO Helping Animals — Laravel Scaffold

This repository contains a Laravel-based scaffold for the "Animal Shelter Management System" (MVP). It includes core modules and a starting data model aligned to the workflows you provided (call management, animal intake, kennel management, medical records, dispatches, costs, campaigns, reporting scaffolding).

What I included
- Docker + docker-compose for local MySQL + PHP environment
- composer.json (Laravel dependencies + Sanctum)
- Config file for shelter lookups
- Migrations for core tables: users, calls, animals, dispatches, kennels, medical_records
- Eloquent models with relationships
- Simple REST API controllers (CRUD skeleton) for calls, animals, medical records
- Seeders to populate lookup data (sample admin user, sample kennels, sample call)
- .env.example

Goal
- Provide a secure starter codebase that implements core entities and APIs required by the workflows. This is an MVP foundation you can expand (add policies, UI, advanced reports, offline sync and more).

Quick start (Docker)
1. Copy .env.example to .env and adjust values as needed.
2. Build & start containers:
   docker-compose up -d --build
3. Install PHP dependencies (inside app container or locally):
   docker-compose exec app composer install
4. Generate app key:
   docker-compose exec app php artisan key:generate
5. Run migrations & seeders:
   docker-compose exec app php artisan migrate --seed
6. Serve (already served by php-fpm + nginx in docker-compose) or use:
   docker-compose exec app php artisan serve --host=0.0.0.0 --port=8000

Auth
- Laravel Sanctum is included for API token authentication. After creating a user you can issue tokens to access endpoints.

APIs (examples)
- GET /api/calls
- POST /api/calls
- GET /api/animals
- POST /api/animals
- GET /api/animals/{id}/medical-records
- POST /api/animals/{id}/medical-records

Next recommended steps
- Add policies & gates for role-based access control
- Implement a front-end (Vue/React) and mobile-friendly PWA
- Implement offline sync queue and conflict resolution
- Implement more controllers for dispatch, kennel assignment, cost tracking, and reporting exports (PDF/Excel)
- Add unit and feature tests

If you want I can prepare additional controllers or a front-end scaffold and a PR checklist.