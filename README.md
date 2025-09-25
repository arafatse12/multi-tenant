# Multi-Tenant Flat & Bill Management System (Laravel 11)

This repository contains a **Laravel 11** project implementing a **multi-tenant building/flat/bill management system**.  
It fulfills the requirements of **tenant isolation**, CRUD for flats & bills, **bill categories**, **due carry-forward**, and **email notifications** on bill creation/payment.  
(Last updated: `2025-09-25`)

---

## 🚀 Quick Start

### 1. Clone & Install
```bash
git clone <repo-url>
cd mtms
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Configure Database
- Create a MySQL database named `mtms`.
- Update your `.env` file with DB credentials:
  ```dotenv
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=mtms
  DB_USERNAME=root
  DB_PASSWORD=yourpassword
  ```

### 3. Run Migrations & Seeders
```bash
php artisan migrate --seed
```

This will seed:
- Roles: `admin`, `owner`
- Users:
  - **Admin:** `admin@example.com` / `password123`
  - **Owner:** `owner1@example.com` / `password123`
- Example `Building`, `Flats`, `Bill Categories`, `Tenant`, and a sample `Bill`.

### 4. Start Development Server
```bash
php artisan serve
```

### 5. Login & Roles
- **Admin Portal:** `/admin/owners`  
- **Owner Portal:** `/owner/flats`

---

## 🌐 Routes & URLs (Cheat Sheet)

> **Note:** Some routes are protected by middleware (`auth`, role checks, and owner scoping). Demo routes are optional and should be disabled in production.

### Authentication
| Purpose              | Method | Path        | Notes                             |
|---------------------|--------|-------------|-----------------------------------|
| Show login form      | GET    | `/login`    | Blade view: `resources/views/auth/login.blade.php` |
| Submit login         | POST   | `/login`    | Redirects based on role (`admin`/`owner`) |
| Logout               | POST   | `/logout`   | Invalidates session, CSRF required |

### Admin (Super Admin)
| Feature            | Method | Path                       | Description |
|--------------------|--------|----------------------------|-------------|
| Owners list        | GET    | `/admin/owners`            | Paginated owners |
| Create owner form  | GET    | `/admin/owners/create`     | Show form |
| Store owner        | POST   | `/admin/owners`            | Create owner + building |
| Show owner         | GET    | `/admin/owners/{owner}`    | Owner details |
| Edit owner         | GET    | `/admin/owners/{owner}/edit` | Edit form |
| Update owner       | PUT    | `/admin/owners/{owner}`    | Update basic info |
| Delete owner       | DELETE | `/admin/owners/{owner}`    | Soft/Hard delete based on model |

| Tenants            | Method | Path                             | Description |
|--------------------|--------|----------------------------------|-------------|
| Tenants list       | GET    | `/admin/tenants`                 | Paginated tenants |
| Create tenant form | GET    | `/admin/tenants/create`          | Show form |
| Store tenant       | POST   | `/admin/tenants`                 | Create tenant |
| Show tenant        | GET    | `/admin/tenants/{tenant}`        | Details |
| Delete tenant      | DELETE | `/admin/tenants/{tenant}`        | Remove tenant |
| Assign building    | POST   | `/admin/tenants/{tenant}/assign` | `building_id` required |

### Owner
| Feature               | Method | Path                         | Description |
|-----------------------|--------|------------------------------|-------------|
| Flats list            | GET    | `/owner/flats`               | Paginated flats (scoped) |
| Create flat form      | GET    | `/owner/flats/create`        | Show form |
| Store flat            | POST   | `/owner/flats`               | Create flat |
| Edit flat             | GET    | `/owner/flats/{flat}/edit`   | Edit form (scoped) |
| Update flat           | PUT    | `/owner/flats/{flat}`        | Update flat |
| Delete flat           | DELETE | `/owner/flats/{flat}`        | Remove flat |

| Bills                 | Method | Path                        | Description |
|-----------------------|--------|-----------------------------|-------------|
| Bills list            | GET    | `/owner/bills`              | Paginated bills (scoped) |
| Create bill form      | GET    | `/owner/bills/create`       | Show form |
| Store bill            | POST   | `/owner/bills`              | Create bill with due carry-forward |
| Edit bill             | GET    | `/owner/bills/{bill}/edit`  | Edit form (scoped) |
| Update bill           | PUT    | `/owner/bills/{bill}`       | Update bill (status, amount, etc.) |
| Delete bill           | DELETE | `/owner/bills/{bill}`       | Remove bill |
| Mark bill as paid     | POST   | `/owner/bills/{bill}/pay`   | Triggers `BillPaid` notification |

### Demo (Local Only — optional)
Enable with `.env`: `ENABLE_DEMO_ROUTES=true`
| Purpose             | Method | Path                 | Notes |
|---------------------|--------|----------------------|-------|
| Demo landing        | GET    | `/demo`              | Simple chooser (optional view) |
| Login as Owner      | GET    | `/demo/login-owner`  | Local only |
| Login as Admin      | GET    | `/demo/login-admin`  | Local only |
| Demo logout         | GET    | `/demo/logout`       | Local only |

---

## 🏢 Multi-Tenant Isolation

- **Owners** can only access **their own building/flats/bills**.
- Enforced at the **service layer** and used by controllers:
  - `FlatService::authorizeFlat()` checks `flat.building.owner_id`
  - `BillService::authorizeFlat()` checks `bill.flat.building.owner_id`
- Use middleware/policies in production for extra safety.
- Database design:
  - `buildings.owner_id` → references user
  - `flats.building_id` → references building
  - `bills.flat_id` → references flat

---

## 📧 Email Notifications

Implemented using **Laravel Notifications**:
- `App\Notifications\BillCreated`
- `App\Notifications\BillPaid`

> By default:  
> `.env` is configured with `MAIL_MAILER=log`, so notifications are written to `storage/logs/laravel.log`.  
> In production, configure `MAIL_MAILER=smtp` and update mail credentials.

---

## 📊 Example SQL Export

- A ready-to-use SQL dump is included at:
  ```
  database/sample/mtms.sql
  ```
- Generate your own after seeding:
  ```bash
  mysqldump -u root -p mtms > database/sample/mtms.sql
  ```

---

## 🛠️ Services Layer (Business Logic)

Business logic is separated into **Services** to keep controllers thin and maintainable:

```
app/
  Services/
    Admin/
      OwnerService.php       # owner CRUD + building creation
      TenantService.php      # tenant CRUD + assignment
    Auth/
      LoginService.php       # credential login/logout + role-based redirect
      DemoLoginService.php   # local-only demo logins
    Owner/
      FlatService.php        # owner-scoped flats (CRUD + authorizeFlat)
      BillService.php        # owner-scoped bills (CRUD, markPaid, notifications)
```

Controllers delegate to these services, and **authorization checks** (multi-tenant guard rails) live inside the service layer.

---

## 🗂 Project Structure (Relevant)

```
app/
  Http/Controllers/
    Admin/
      OwnerController.php
      TenantController.php
    Auth/
      LoginController.php
      DemoLoginController.php
    Owner/
      BillController.php
      FlatController.php
  Models/
    Bill.php
    BillCategory.php
    Building.php
    Flat.php
    Tenant.php
    User.php
  Notifications/
    BillCreated.php
    BillPaid.php
  Services/
    Admin/
      OwnerService.php
      TenantService.php
    Auth/
      LoginService.php
      DemoLoginService.php
    Owner/
      BillService.php
      FlatService.php

database/
  migrations/
  seeders/DatabaseSeeder.php
  sample/mtms.sql
```

---

## ✅ Code Standards

- **PSR-12** coding standard.
- **DocBlocks** on controllers, services, and seeders (`@param`, `@return`, `@throws`).
- Controllers remain thin; **Services** contain reusable business logic.
- Environment managed via `.env` / `.env.example`.

---

## 🔒 Production Tips (Recommendations)

- Protect routes with `auth` and role middleware; avoid exposing demo routes in prod (`ENABLE_DEMO_ROUTES=false`).
- Use `QUEUE_CONNECTION=database` for notifications/emails in prod.
- Configure `MAIL_MAILER=smtp` with real credentials.
- Harden rate limiting for auth routes; enable `X-Frame-Options`, `X-Content-Type-Options`, and HTTPS.
- Add DB indexes for any frequent filters (e.g., `bills.flat_id`, `flats.building_id`, `buildings.owner_id`).
- Monitor logs (`laravel.log`) and consider Sentry/Bugsnag.
- Regular backups for DB + `.env` (never commit `.env`).

---

## Author

**Kazi Arafat Mia**  
Senior Software Engineer  
📧 sajib123arafat@gmail.com