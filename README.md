# Training Institute Management System — Workshop 4

A Laravel web application built for **6CS056 Advanced Full Stack Development**, implementing session-based authentication, route protection middleware, role-based access control (`user` vs. `admin`), database seeding, and Gate-based ownership authorization.

---

## Features Implemented (Workshop 4)

* **Authentication System (`AuthController`):**
  * User registration (`/register`) with server-side validation (`unique:users,email`, `min:8`, `confirmed`) and automatic login upon account creation.
  * User login (`/login`) with credential verification, generic error messaging to prevent user enumeration, and session ID regeneration (`$request->session()->regenerate()`).
  * Secure logout (`POST /logout`) with session invalidation and CSRF token regeneration.
* **Route Protection Middleware:**
  * `guest` middleware restricts `/login` and `/register` to unauthenticated visitors.
  * `auth` middleware restricts `/courses`, `/students`, and `/logout` to authenticated users.
* **Dynamic Navigation (`@auth` / `@guest`):**
  * Unauthenticated visitors see **Login** and **Register** links.
  * Authenticated users see **Courses**, **Students**, and a **Log Out** form button.
* **Role-Based Access Control & Database Seeding:**
  * Added a `role` column to the `users` table defaulting to `'user'`, excluded from mass assignment (`$fillable`) to prevent privilege escalation during registration.
  * Created `AdminSeeder` to provision the default administrator account (`admin@example.com`).
* **Course Ownership & Gate Authorization:**
  * Linked `courses` to `users` via a `user_id` foreign key (`cascadeOnDelete`).
  * Regular users only view and manage courses they created.
  * Defined the `manage-course` Gate in `AppServiceProvider` to enforce ownership checks on `show`, `edit`, `update`, and `destroy` actions, while granting administrators (`role === 'admin'`) full visibility and management access across all courses.

---

## Setup & Installation

1. **Switch to the `Workshop4` branch:**
   ```bash
   git checkout Workshop4
   ```

2. **Install dependencies & configure environment:**
   ```bash
   composer install
   cp .env.example .env
   php artisan key:generate
   ```
   *(Update `DB_DATABASE`, `DB_USERNAME`, and `DB_PASSWORD` in `.env` to match your local MySQL configuration.)*

3. **Run migrations and seed the Admin account:**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

4. **Start the development server:**
   ```bash
   php artisan serve
   ```
   Open `http://127.0.0.1:8000` in your browser.

---

## Seeded Administrator Credentials

| Role | Name | Email | Password |
| :--- | :--- | :--- | :--- |
| `admin` | Admin | `admin@example.com` | `Admin@123` |

*(Any account created through `/register` is automatically assigned the `user` role.)*

---

## Project Structure Highlights

* `app/Http/Controllers/AuthController.php` — Registration, login, and logout handlers.
* `app/Http/Controllers/CourseController.php` — Owner-scoped course listing, creation, and Gate authorization checks.
* `app/Providers/AppServiceProvider.php` — `manage-course` Gate definition.
* `app/Models/User.php` & `app/Models/Course.php` — `hasMany` and `belongsTo` Eloquent relationships.
* `database/migrations/` — Migrations adding `role` to `users` and `user_id` foreign key to `courses`.
* `database/seeders/AdminSeeder.php` — Seeds the default administrator user.
* `resources/views/auth/` — `login.blade.php` and `register.blade.php` views.
* `routes/web.php` — Route definitions grouped under `guest` and `auth` middleware.
