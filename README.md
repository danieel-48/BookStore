# BookStore Full Stack

Full stack bookstore management platform built with:

- Backend: Laravel + JWT + Hexagonal Architecture
- Frontend: React + TypeScript + Vite + Tailwind
- Database: MySQL (Docker)

## Project Structure

- `backend/`: Laravel API (hexagonal layers in `app/Domain`, `app/Application`, `app/Infrastructure`, `app/Http`)
- `frontend/`: Feature-based React app (`src/features/<feature>/{components,hooks,services,types}`)
- `docker-compose.yml`: MySQL service for local development

## Backend Setup

1. Start MySQL:
   - `docker compose up -d`
2. Configure backend env:
   - Copy `backend/.env.example` to `backend/.env`
3. Install dependencies:
   - `cd backend`
   - `composer install`
4. Generate key and JWT secret:
   - `php artisan key:generate`
   - `php artisan jwt:secret`
5. Run migrations and seed:
   - `php artisan migrate --seed`
6. Start API:
   - `php artisan serve`

Default users (seeded):

- ADMIN: `admin@bookstore.test` / `admin123`
- EMPLOYEE: `employee@bookstore.test` / `employee123`

## Frontend Setup

1. Configure frontend env:
   - Copy `frontend/.env.example` to `frontend/.env`
2. Install dependencies:
   - `cd frontend`
   - `npm install`
3. Run app:
   - `npm run dev`

## API Modules

- `POST /api/v1/auth/login`
- `GET /api/v1/auth/me`
- `POST /api/v1/auth/logout`
- CRUD:
  - `/api/v1/users` (ADMIN only)
   - `/api/v1/clients` (all authenticated users can create/read/update; delete is ADMIN only)
   - `/api/v1/books` (all authenticated users can create/read/update; delete is ADMIN only)
- Sales:
  - `POST /api/v1/sales`
  - `GET /api/v1/sales/{sale}`
- Reports:
  - `GET /api/v1/reports/sales?period=daily|monthly|yearly&client_id=&book_id=&user_id=&date=`

## Notes

- API responses follow:
  - `{ success: boolean, message: string, data: any }`
- `POST /api/v1/auth/login` is rate-limited (5 attempts per minute by email + IP).
- Internal backend exceptions are logged daily to `backend/storage/logs/ErrorLog-YYYY-MM-DD.log`.
- Caught exceptions inside `try-catch` blocks should log through the `internal_errors` channel before returning the API error response.
- Sales are processed in DB transactions with stock validation and stock updates.
- Frontend stores JWT in `localStorage`, protects routes, and clears session on 401 responses.
