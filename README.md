# BGT Technical — Corporate Website & CMS

<div align="center">

**Engineering, procurement and project-management excellence for the oil & gas industry — online.**

[![Live Preview](https://img.shields.io/badge/Live%20Preview-preview.bgtechnical.info-1d4ed8?style=for-the-badge&logo=googlechrome&logoColor=white)](https://preview.bgtechnical.info/)
[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.2%20%E2%80%93%208.4-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-Production-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![License](https://img.shields.io/badge/License-Private%20%26%20Proprietary-111827?style=for-the-badge&logo=lock&logoColor=white)](#license)

<img src="docs/screenshots/home.jpg" alt="BGT Technical homepage — Zero Compromise Smart Engineering" width="100%" />

</div>

---

## Why BGT Technical stands out

- **Complete corporate website + full CMS in one Laravel application** — a public marketing site and a role-protected admin back office that manages every word and image on it.
- **Built for the oil & gas industry** — pipeline integrity, process optimisation, energy infrastructure and production enhancement services presented with the credibility of a company operating since 1988.
- **Every section is editable from the AdminLTE 4 dashboard** — company profile, services, projects, case studies, blog, gallery, awards, FAQs, testimonials, staff, clients, partners and more.
- **Lead-generation engine** — contact/enquiry forms, newsletter subscriptions and a searchable leads inbox keep commercial opportunities inside the system.
- **Cloud-ready media pipeline** — service, project, gallery, blog and team images are stored on a Cloudflare R2 (S3-compatible) disk and delivered fast to every page.
- **Modern, maintainable stack** — Laravel 12, PHP 8.2+, MySQL, Blade, Tailwind CSS, Vite, Alpine.js and Breeze authentication.
- **Production-ready** — live on SiteGround (PHP 8.4) with verified **200 OK** responses on home, products, login and health-check routes.
- **Responsive, polished and accessible** — a bold navy/gold brand identity, animated hero slider, clean typography and mobile-friendly layouts across the public site.

> **Live site:** <https://preview.bgtechnical.info/>

---

## Screenshots

| Products & Services | About Us |
|:---:|:---:|
| [![Products & Services](docs/screenshots/products.jpg)](https://preview.bgtechnical.info/products) | [![About Us](docs/screenshots/about.jpg)](https://preview.bgtechnical.info/about-us) |
| **Case Studies** | **Media Gallery** |
| [![Case Studies](docs/screenshots/case-studies.jpg)](https://preview.bgtechnical.info/case-studies) | [![Media Gallery](docs/screenshots/gallery.jpg)](https://preview.bgtechnical.info/gallery) |
| **Contact & Enquiries** | **Home Page — Full Overview** |
| [![Contact Us](docs/screenshots/contact.jpg)](https://preview.bgtechnical.info/contact-us) | [![Home Page — Full Overview](docs/screenshots/home-full.jpg)](docs/screenshots/home-full.jpg) |

---

## Tech stack

| Layer | Technology |
|---|---|
| **Framework** | Laravel 12 (PHP 8.2 – 8.4) |
| **Admin UI** | AdminLTE 4 |
| **Frontend** | Blade, Tailwind CSS, Vite 7, Alpine.js, vanilla JS |
| **Auth** | Laravel Breeze (sessions + role middleware) |
| **Database** | MySQL (production) / SQLite (local quick start) |
| **Media Storage** | Cloudflare R2 via Flysystem AWS S3 v3 driver |
| **Content Sanitisation** | mews/purifier (HTMLPurifier) |
| **Hosting** | SiteGround (Site Tools) — production PHP 8.4 |

---

## Public website

The public-facing site is fully dynamic and covers:

- **Home** — animated hero slider, company overview, services, projects, awards, recognitions, case studies, latest articles and clients
- **About Us** — company story, mission, leadership and company locations
- **Products & Services** — service catalogue with process breakdowns and imagery
- **Case Studies** — detailed project outcomes with filtering and project links
- **Projects & Testimonials** — portfolio, partners, clients and success stories
- **News & Media** — blog/articles with categories, popular posts and search
- **Media Gallery** — filterable awards, recognitions, site visits, conferences and base visits
- **Careers & Contact** — enquiry form, newsletter subscription and company contact details
- **Search** — site-wide search results

---

## Admin panel

Log in at `/login` and go to `/admin/dashboard`. The dashboard is built with AdminLTE 4 and protected by role-based middleware.

| Section | What you can manage |
|---|---|
| **Company** | Company details, profiles, logos, locations, awards, recognitions |
| **Services** | Services and service-process steps, images, ordering |
| **Projects** | Projects, project images, clients, partners, testimonials |
| **Case Studies** | Published case studies, cover images, linked projects/services |
| **CMS** | Blog articles, authors, categories and rich content |
| **Gallery** | Gallery items by category (awards, site visits, conferences, etc.) |
| **FAQ** | FAQ categories and questions |
| **Leads** | Contact-form enquiries and newsletter subscribers |
| **HR** | Staff and managers |
| **System** | Admin users, roles, access and account settings |

---

## Getting started (local development)

### Prerequisites

| Tool | Version | Purpose |
|---|---|---|
| [Laragon](https://laragon.org/download/) | >= 6.0 | Apache/Nginx, MySQL, PHP and Composer |
| PHP | 8.2 – 8.4 | Laravel 12 requirement (**use 8.4**) |
| Composer | >= 2.x | PHP dependency manager |
| Node.js | >= 20.x | Frontend asset compilation |
| NPM | >= 10.x | Package manager |
| Git | any | Version control |

> **Important:** PHP 8.6+ is not supported by this application's dependency set yet. Using PHP 8.6 causes an HTTP 500 — run 8.4 in production.

### 1. Clone the repository

```bash
cd C:\laragon\www
git clone https://github.com/Bendy-Paul/BGT-LARAVEL.git
cd BGT-LARAVEL
```

### 2. Configure Laragon

Add a virtual host to Laragon's Apache/Nginx configuration:

```apache
<VirtualHost *:80>
    DocumentRoot "C:/laragon/www/BGT-LARAVEL/public"
    ServerName bg-technical.test
    ServerAlias *.bg-technical.test
    <Directory "C:/laragon/www/BGT-LARAVEL/public">
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

Add this line to `C:\Windows\System32\drivers\etc\hosts`:

```
127.0.0.1  bg-technical.test
```

Restart Laragon.

### 3. Install dependencies

```bash
composer install
npm install
```

### 4. Configure the environment

```bash
cp .env.example .env
php artisan key:generate
```

Update `.env` with your local database credentials, for example:

```dotenv
APP_URL=http://bg-technical.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bg_technical
DB_USERNAME=root
DB_PASSWORD=
```

Create the database in Laragon (Menu → MySQL → Create Database) or run:

```sql
CREATE DATABASE IF NOT EXISTS bg_technical;
```

For local image uploads, set `FILESYSTEM_DISK=public` if you are not using Cloudflare R2 credentials.

### 5. Migrate and seed

```bash
php artisan migrate --seed
php artisan storage:link
```

### 6. Build assets and start

```bash
npm run build
```

Or run the full development environment with hot reload:

```bash
npm run dev
```

Open <http://bg-technical.test> or <http://127.0.0.1:8000>.

---

## Create an admin user

After migrating, log in at `/login` and go to `/admin/dashboard`. To create or promote an admin user:

```bash
php artisan tinker
```

```php
$user = new \App\Models\User();
$user->first_name = 'Admin';
$user->last_name = 'User';
$user->username = 'admin';
$user->email = 'admin@bg-technical.com';
$user->password = bcrypt('change-this-password');
$user->is_admin = true;
$user->is_staff = true;
$user->is_active = true;
$user->save();
```

---

## Project structure

```
BGT-LARAVEL/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          ← Admin CRUD controllers (domain-organised)
│   │   │   │   └── Company/
│   │   │   │       ├── AwardController.php
│   │   │   │       └── RecognitionController.php
│   │   │   └── Public/         ← Public website controller
│   │   └── Requests/
│   │       └── Admin/
│   │           └── Company/    ← Form validation requests
│   ├── Models/
│   │   ├── User.php
│   │   ├── Company/            ← Company, awards, recognitions, locations
│   │   ├── Cms/                ← Articles, authors, case studies
│   │   ├── Faq/                ← FAQ categories and questions
│   │   ├── Gallery/            ← Gallery items
│   │   ├── Geography/          ← Countries, states, cities
│   │   ├── Hr/                 ← Staff and managers
│   │   ├── Lead/               ← Leads and newsletters
│   │   ├── Project/            ← Projects, images, clients, partners, testimonials
│   │   └── Service/            ← Services and process steps
│   └── ...
├── config/                     ← Application configuration
├── database/
│   ├── migrations/             ← Database schema
│   └── seeders/                ← Demo / sample data
├── public/
│   ├── build/                  ← Compiled Vite assets
│   ├── images/                 ← Static site images
│   └── storage/ → storage/app/public  ← Upload symlink
├── resources/
│   ├── views/
│   │   ├── admin/              ← Admin dashboard views
│   │   └── public/             ← Public website views
│   └── ...
├── routes/
│   ├── web.php                 ← Public + admin routes
│   └── auth.php                ← Authentication routes
├── storage/
│   └── app/public/             ← Local uploads / R2 mirror
└── tests/
```

---

## Useful commands

```bash
# Development
npm run dev                  # Vite dev server + Laravel serve + queue/pail
npm run build                # Build production assets

# Laravel
php artisan migrate --seed   # Create schema and demo data
php artisan storage:link     # Link public/storage to storage/app/public
php artisan config:cache     # Cache configuration for production
php artisan view:cache       # Cache Blade views for production
php artisan optimize:clear   # Clear all caches
php artisan route:list       # List registered routes

# Testing
php artisan test             # Run the test suite
```

> **Do not run `php artisan route:cache` or bare `php artisan optimize` in production.** `routes/web.php` contains Closure routes (`/coming-soon`, `/privacy-policy`, etc.) that cannot be serialised into a route cache.

---

## Production deployment notes

- **PHP version:** use **PHP 8.4** (8.2 – 8.4 supported). PHP 8.6 currently breaks the framework stack with an HTTP 500.
- **Document root:** point the domain document root at the project's **`public/`** directory — never expose the project root or `.env`.
- **Environment:** use a server-specific `.env` with `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`, database credentials and `APP_KEY`; never upload local `.env` files.
- **Media:** the Blade templates use `Storage::disk('r2')`, so production requires the Cloudflare R2 / S3 environment keys (`AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_BUCKET`, `AWS_ENDPOINT`, `AWS_URL`, `AWS_DEFAULT_REGION=auto`).
- **Caches:** after deployment run `php artisan optimize:clear`, `php artisan config:cache` and `php artisan view:cache`.
- **Storage permissions:** ensure `storage/` and `bootstrap/cache/` are writable by the web server.

---

## License

**Private & proprietary** — © B.G. Technical Limited. All rights reserved. Not for public redistribution.
