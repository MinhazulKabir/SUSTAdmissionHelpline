# SUST Admission Helpline

A modern **Laravel 13** and **PHP 8.3+** web application built to assist undergraduate admission candidates and guardians visiting **Shahjalal University of Science and Technology (SUST), Sylhet**.

It provides campus information, Sylhet-to-SUST transportation routes and fares, district student associations, nearby hotels and restaurants, emergency contacts, and a role-protected admin panel for managing helpline data.

---

## Features

### Public Portal
- **Campus Overview (`/`)**: Bilingual overview of SUST, schools & departments, residential halls, Vice-Chancellors, official portal links, and live helpline statistics.
- **Transportation & Route Map (`/transportation`)**: Filter routes by starting point, destination, or keyword; view intermediate stops and estimated BDT fares; preview routes on an interactive Leaflet + OpenStreetMap view centered on SUST Kumargaon (`24.9172, 91.8319`), use browser GPS location, or open turn-by-turn directions in Google Maps. No paid map API key is required.
- **District Associations (`/association`)**: Searchable, paginated directory of SUST district student associations (`?q=` and legacy `?search_association=` supported, query strings preserved across pages).
- **Hotels (`/hotel-information`)**: Searchable Sylhet hotel listings with addresses, click-to-call `tel:` numbers, and descriptions.
- **Restaurants (`/restaurant-information`)**: Searchable dining listings around Sylhet city and SUST campus.
- **Emergency Info & Tips (`/emergency-information`)**: Quick-dial emergency pills (`999`, `16263`, `01320-069998`, `333`), police/medical helplines, and admission-day travel & weather guidance.
- **User Guide (`/guide`)**: Clear Bengali and English walkthrough of every section.

### Admin Panel (`/admin`)
- **Authorization & Security**: Protected by `auth` and `can:admin` gate (`User::isAdmin()`), rate-limited login (`5` attempts per email + IP), session regeneration on login, and `App\Support\HtmlSanitizer` allowlist sanitization to prevent XSS.
- **Content Management**: Full CRUD + search + soft-delete Trash / Restore / Permanent Delete / Bulk Trash across:
  - Transport Routes (`admin.transportations.*`)
  - District Associations (`admin.associations.*`)
  - Hotels (`admin.hotels.*`)
  - Restaurants (`admin.restaurants.*`)
  - Emergency Information (`admin.emergency-infos.*`)
- **User & Role Management**: Admin CRUD for users (`admin.users.*`) and roles (`admin.roles.*`) with guards preventing self-deletion, self-demotion, deleting the last administrator, or deleting built-in system roles (`admin`, `member`).
- **Account Security**: Authenticated password change (`/change-password`) and password reset flow (`/forgot-password`).

---

## Tech Stack

- **PHP**: `^8.3` (strict types, backed enums, typed properties, Laravel 13 model attributes)
- **Framework**: Laravel `^13.17`
- **Database**: SQLite (zero-config local default), MySQL / MariaDB, or PostgreSQL
- **Frontend**: Server-rendered Blade layouts & components (`resources/views/components/`), custom CSS design system (`public/css/app.css`), zero-build vanilla JS (`public/js/app.js`), and Leaflet/OpenStreetMap
- **Testing & Linting**: PHPUnit `^12.5` & Laravel Pint `^1.27`

---

## Quick Start

### Prerequisites
- PHP **8.3+** with `pdo_sqlite` (or `pdo_mysql` / `pdo_pgsql`), `mbstring`, `openssl`, `tokenizer`, `xml`, `dom`, and `ctype`
- [Composer](https://getcomposer.org/)

### Installation

1. **Clone the repository and install dependencies**
   ```bash
   git clone https://github.com/MinhazulKabir/sustAdmissionHelpline.git
   cd sustAdmissionHelpline
   composer install
   ```

2. **Configure environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

3. **Create the database and run migrations + seeders**

   - **Option A: SQLite (default — fastest local setup)**
     ```bash
     touch database/database.sqlite
     php artisan migrate --seed
     ```
   - **Option B: MySQL / MariaDB**
     Update `.env` (`DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`), then run:
     ```bash
     php artisan migrate --seed
     ```

4. **Start the development server**
   ```bash
   php artisan serve
   ```
   Open [http://localhost:8000](http://localhost:8000).

---

## Default Admin Credentials

Seeded by `Database\Seeders\UserSeeder`:

- **Login URL**: `http://localhost:8000/login`
- **Email**: `admin@admin.com`
- **Password**: `password`

> Change the default password immediately via `/change-password` before deploying to any public environment.

### Optional Configuration

- `GOOGLE_MAPS_API_KEY`: Optional Google Maps JS API key in `.env` (`config/services.php`). The built-in Leaflet + OpenStreetMap route map and Google Maps direction links work without any API key.
- Health check endpoint: `GET /up`

---

## Testing & Code Style

Run the automated unit and feature test suite (uses in-memory SQLite configured in `phpunit.xml`):

```bash
php artisan test
# or
composer test
```

Check or fix code formatting with Laravel Pint:

```bash
composer lint    # check formatting
composer format  # auto-fix formatting
```

---

## Project Structure

```text
app/
├── Enums/UserRole.php                  # Backed enum for system roles (admin, member)
├── Http/
│   ├── Controllers/
│   │   ├── Admin/                      # Admin CRUD controllers + HandlesSoftDeletes trait
│   │   ├── Auth/                       # Login, password change, and password reset controllers
│   │   └── *Controller.php             # Public helpline controllers
│   └── Requests/                       # Validated FormRequests for Auth and Admin
├── Models/                             # Eloquent models with Laravel 13 #[Fillable], #[Scope], #[Table]
├── Providers/AppServiceProvider.php    # Strict Eloquent mode, pagination view, admin Gate
└── Support/HtmlSanitizer.php           # DOMDocument allowlist sanitizer for safe rich text
database/
├── factories/                          # Model factories for testing and seeding
├── migrations/                         # Clean schema migrations (users/roles, cache/jobs, helpline)
└── seeders/                            # Idempotent RoleSeeder, UserSeeder, HelplineSeeder
public/
├── css/app.css                         # Custom responsive CSS design system
├── js/app.js                           # Vanilla JS interactions & Leaflet route map
└── favicon.svg
resources/views/
├── admin/                              # Admin dashboard & CRUD views + shared partials
├── auth/                               # Sign-in and password management views
├── components/                         # Reusable Blade components (alert, form-field, search-bar, etc.)
├── layouts/                            # Public, Admin, and Auth layouts
└── pages/                              # Public pages (home, transportations, associations, etc.)
tests/
├── Feature/                            # Public pages, auth/RBAC, and Admin CRUD tests
└── Unit/                               # HtmlSanitizer and Transportation model tests
```

---

## Credits & License

- **Author**: Minhazul Kabir
- **Supervisor**: Md. Mahadi Hasan Nahid, Department of Computer Science and Engineering (CSE), Shahjalal University of Science and Technology (SUST), Sylhet - 3114
- **License**: Open-source under the [MIT License](https://opensource.org/licenses/MIT). Adaptable for any university or educational institution.
