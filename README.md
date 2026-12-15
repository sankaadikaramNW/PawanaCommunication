# Pawana Communication — Dynamic Business Website & CMS Admin Panel

A production-quality, responsive PHP 8.2+ & MySQL 8 web application for **Pawana Communication** (mobile phones, accessories, books, school & office stationery, and communication services), paired with a role-based CMS Administration Panel.

---

## 1. Architecture & Directory Structure

```text
PawanaCommunication/
├── app/
│   ├── Core/               # Bootstrap, Database (PDO), Auth, Security, CSRF, Uploader, Validator, Paginator, Logger, Env
│   ├── Helpers/            # Global escaping, URL, LKR formatting, WhatsApp link, flash & slug helpers
│   ├── Models/             # Relational PDO models for all 15 tables
│   ├── Services/           # PublicDataService for optimized homepage/catalogue/detail hydration
│   └── Views/
│       ├── admin/          # Shared CMS admin layout & responsive sidebar
│       └── partials/       # Reusable public head, brand intro, header, footer, product-card
├── config/
│   ├── app.php             # Application, session, throttling, and upload settings
│   └── database.php        # PDO database connection settings (reads from .env)
├── database/
│   ├── schema.sql          # Complete MySQL 8 / MariaDB InnoDB utf8mb4 schema (15 tables + FKs + indexes)
│   └── seed.sql            # Initial categories, 12 products, 4 hero slides, banners, 8 services, settings & default admins
├── public/                 # Web Document Root
│   ├── index.php           # Dynamic homepage
│   ├── products.php        # Searchable, filterable, paginated product catalogue
│   ├── product-details.php # SEO-friendly product page with multi-image gallery & related products
│   ├── categories.php      # All categories grid with product counts
│   ├── about.php           # Dynamic About Us & business benefits page
│   ├── contact.php         # Dynamic store contact, Google Maps embed & quick WhatsApp inquiry builder
│   ├── privacy-policy.php  # Privacy Policy page
│   ├── terms.php           # Terms & Conditions page
│   ├── sitemap.php         # Dynamic XML sitemap (/sitemap.xml)
│   ├── robots.txt          # Search engine crawl rules
│   ├── 404.php             # Custom branded 404 page
│   ├── api/products.php    # JSON endpoint for homepage live filtering & Quick View modal
│   ├── admin/              # CMS Administration Panel (/admin)
│   │   ├── index.php, login.php, logout.php, dashboard.php
│   │   ├── products/       # Full CRUD + gallery management + AJAX toggles
│   │   ├── categories/     # Full CRUD + safe deletion guard when products exist
│   │   ├── hero-slides/    # Hero slider CRUD
│   │   ├── banners/        # Promotional banners CRUD with Flatpickr date scheduling
│   │   ├── services/       # Communication services CRUD
│   │   ├── homepage/       # About section & Business Benefits strip management
│   │   ├── settings/       # Branding, contact, maps, SEO, intro animation toggle & social links (Super Admin)
│   │   ├── users/          # Admin account & RBAC management (Super Admin)
│   │   └── activity-logs/  # Searchable audit trail (Super Admin)
│   └── assets/
│       ├── css/public.css
│       ├── js/public.js
│       ├── images/seed/    # Local vector assets for zero broken external images
│       └── uploads/        # Randomized image uploads (.htaccess blocks script execution)
├── storage/logs/           # Production-safe error logs
├── .env.example
└── .htaccess               # Protects internal directories if served above public/
```

### Architectural & Security Highlights
- **Web Root Isolation:** `app/`, `config/`, `database/`, `storage/`, and `.env` reside outside `public/`. Even if deployed on shared hosting above `public/`, root `.htaccess` blocks direct HTTP access to internal folders.
- **Database Security:** Native PDO with `ATTR_EMULATE_PREPARES = false`, prepared statements everywhere, InnoDB transactions for multi-step writes, `RESTRICT` foreign key on `products.category_id`, and `CASCADE` on `product_images.product_id`.
- **Auth & RBAC:** `password_hash()` / `password_verify()`, `session_regenerate_id(true)` on login, 30-minute idle session timeout, IP + username login attempt throttling (`login_attempts`), CSRF verification on every POST/AJAX mutation, and two seeded roles (`Super Admin` and `Content Manager`).
- **Upload Security:** Validates `finfo(FILEINFO_MIME_TYPE)` and `getimagesize()`, restricts to JPG/PNG/WebP up to 5MB, generates 32-char random hex filenames, and blocks PHP/SVG/script execution via `public/assets/uploads/.htaccess`.
- **Animations & UX:** GSAP 3 branding intro (1.5–2.3s, plays once per browser session, skippable, respects `prefers-reduced-motion`), Swiper.js 11 hero slider with Page Visibility pause/resume, and GSAP ScrollTrigger section reveals.

---

## 2. Installation Instructions (Local / XAMPP or Production)

### Requirements
- PHP **8.2+** (with `pdo_mysql`, `fileinfo`, `gd`, `mbstring`, `openssl` extensions)
- MySQL **8.0+** (or MariaDB **10.4+**)
- Apache with `mod_rewrite` enabled (or Nginx / PHP built-in server for local dev)

### Step 1: Configure Environment
Copy `.env.example` to `.env` in the project root and set your database credentials and URL:
```bash
cp .env.example .env
```
Update `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, and `APP_URL` (set `SESSION_SECURE=true` when serving over HTTPS).

### Step 2: Create & Seed Database
Import the schema and initial seed data into MySQL:
```bash
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seed.sql
```

### Step 3: Run Locally
Point your Apache VirtualHost `DocumentRoot` to `/path/to/PawanaCommunication/public`, **or** run PHP's built-in server for quick local testing:
```bash
php -S localhost:8000 -t public
```
- Public Website: `http://localhost:8000/`
- CMS Admin Panel: `http://localhost:8000/admin`

---

## 3. Default Administrator Accounts

Seeded by `database/seed.sql`:

| Role | Username | Email | Initial Password |
| :--- | :--- | :--- | :--- |
| **Super Admin** | `admin` | `admin@pawanacommunication.lk` | `Admin@Pawana2026!` |
| **Content Manager** | `manager` | `manager@pawanacommunication.lk` | `Manager@Pawana2026!` |

> **Important:** Immediately sign in to `/admin`, open **Admin Users**, and change both default passwords before deploying to a live server.

---

## 4. Production Deployment Checklist
1. Ensure `.env` has `APP_ENV=production`, `APP_DEBUG=false`, and `SESSION_SECURE=true` (under HTTPS).
2. Point the web server VirtualHost root directly to `public/`.
3. Verify write permissions on `public/assets/uploads/` and `storage/logs/`.
4. Verify `mod_rewrite` is enabled so SEO routes (`/products`, `/product/{slug}`, `/categories`, `/about`, `/contact`, `/sitemap.xml`) resolve cleanly.
5. Change default administrator passwords and verify `Website Settings` (phone, WhatsApp number, Google Maps embed URL, and SEO metadata).
