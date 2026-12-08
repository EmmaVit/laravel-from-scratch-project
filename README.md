# Laravel From Scratch — Projects & PHP Fundamentals

A collection of hands-on PHP exercises, a custom vanilla PHP router, and progressive **Laravel 13** applications culminating in **`pro3_final`** — a full-stack project and task-tracking web application.

---

## Repository Structure

| Folder | Description |
| :--- | :--- |
| `demo1/` | PHP fundamentals — variables, string interpolation, data types (`var_dump`), and arithmetic operators. |
| `prac/` | Beginner PHP & HTML integration with indexed arrays. |
| `prac2/` | Rendering arrays as HTML lists using `foreach` and shorthand `<?= ?>` templates. |
| `demo/` | Associative arrays rendered dynamically as linked HTML lists. |
| `php router/` | Custom front-controller URI router in vanilla PHP (`router.php`, `controllers/`, `views/404.php`). |
| `pro2/` | Clean Laravel 13 application skeleton configured with Vite and SQLite. |
| `pro3_final/` | **Final Project** — Full Laravel 13 application for capturing and tracking projects, statuses, reference links, featured images, and step-by-step checklists. |

---

## Featured Application (`pro3_final`)

**`pro3_final`** is built with **Laravel 13**, **Blade Components**, **Tailwind CSS v4**, **Alpine.js**, **SQLite**, and **Pest**.

### Key Features
- **Authentication**: User registration, sign-in, and session logout.
- **Project & Task Management**: Create, view, edit, and delete entries with status badges (`Pending`, `In Progress`, `Completed`) and status filtering.
- **Steps Checklist**: Add, toggle, and delete actionable to-do steps for each entry.
- **Attachments & Links**: Upload optional featured images and attach reference URLs.
- **Automated Tests**: Feature and unit tests written with **Pest** (`tests/Feature`, `tests/Unit`).

---

## Getting Started (`pro3_final`)

### Prerequisites
- **PHP** >= 8.3
- **Composer**
- **Node.js** & **npm**

### Installation

```bash
cd pro3_final

# Install PHP and JS dependencies, create .env, generate app key, and run migrations
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
php artisan storage:link
npm install
```

> **Windows (PowerShell):** Use `Copy-Item .env.example .env` and `New-Item database/database.sqlite -ItemType File -Force` instead of `cp` and `touch`.

### Running the App

Start the Laravel server, queue worker, and Vite dev server together:

```bash
php artisan dev
```

Then open [http://localhost:8000](http://localhost:8000) in your browser.

### Running Tests

```bash
php artisan test
```

---

## Author

**Emmanuel Brenyah Addae** ([@EmmaVit](https://github.com/EmmaVit))
