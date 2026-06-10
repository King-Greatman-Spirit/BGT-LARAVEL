# BGT Technical — Corporate CMS

A Laravel-based corporate content management system for BGT Technical Limited. Built with Laravel 12, AdminLTE 4, and MySQL.

---

## Prerequisites

Before setting up the project, ensure you have the following installed:

| Tool | Version | Purpose |
|------|---------|---------|
| [Laragon](https://laragon.org/download/) | >= 6.0 | Local development environment (Apache, Nginx, MySQL, PHP) |
| PHP | >= 8.2 | Laravel 12 requirement |
| Composer | >= 2.x | PHP dependency manager |
| Node.js | >= 20.x | Frontend asset compilation |
| NPM | >= 10.x | Node package manager |
| Git | any | Version control |

### Installing Laragon

1. Download Laragon from [laragon.org/download](https://laragon.org/download/)
2. Run the installer (select **Full** installation to get Apache, Nginx, MySQL, PHP, Composer, and Node bundled)
3. Launch Laragon — you'll see it in the system tray
4. Go to **Menu → Preferences → Path Mappings** and ensure the `www` directory is set to your preferred workspace location (default: `C:\laragon\www`)
5. Start Laragon services by clicking the **Start All** button

---

## Installation

### 1. Clone the repository

Open a terminal (Git Bash, PowerShell, or CMD) and navigate to your Laragon `www` directory:

```bash
cd C:\laragon\www
git clone <repository-url> BG-Technical
cd BG-Technical
```

### 2. Configure Laragon

1. Open Laragon's **Menu → Apache → httpd-vhosts.conf** and add:
   ```apache
   <VirtualHost *:80>
       DocumentRoot "C:/laragon/www/BG-Technical/public"
       ServerName bg-technical.test
       ServerAlias *.bg-technical.test
       <Directory "C:/laragon/www/BG-Technical/public">
           Options Indexes FollowSymLinks
           AllowOverride All
           Require all granted
       </Directory>
   </VirtualHost>
   ```
2. Open `C:\Windows\System32\drivers\etc\hosts` (as Administrator) and add:
   ```
   127.0.0.1  bg-technical.test
   ```
3. Restart Laragon (**Menu → Restart**)

> **Alternative:** You can use Laragon's built-in **Quick Create** → **laravel** to auto-create the virtual host, but since this repo is already cloned, manual vhost config is required.

### 3. Install PHP dependencies

```bash
composer install --no-dev --optimize-autoloader
```

For development:

```bash
composer install
```

### 4. Install Node dependencies

```bash
npm install
```

### 5. Environment configuration

Copy the example environment file:

```bash
cp .env.example .env
```

Update the `.env` file with your database credentials:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bg_technical
DB_USERNAME=root
DB_PASSWORD=
```

> **Laragon default MySQL:** username `root`, password empty. Create the database via **Laragon Menu → MySQL → Create Database** or run:
> ```sql
> CREATE DATABASE IF NOT EXISTS bg_technical;
> ```

### 6. Generate application key

```bash
php artisan key:generate
```

### 7. Run database migrations

```bash
php artisan migrate
```

### 8. Create storage symlink

```bash
php artisan storage:link
```

### 9. Compile frontend assets

```bash
npm run build
```

For development with hot-reload:

```bash
npm run dev
```

### 10. Start the application

Visit: [http://bg-technical.test](http://bg-technical.test)

Or use Laravel's built-in server to test on a different port:

```bash
php artisan serve
```

---

## Running the Project

### Start Laragon services

Always ensure Laragon's **Start All** is active (Apache/MySQL icons turn green).

### Quick start command

```bash
npm run dev
```

This runs the full dev environment (from `composer.json`):

```
php artisan serve      → http://127.0.0.1:8000
php artisan queue:listen
php artisan pail
npm run dev            → Vite hot-reload
```

---

## Default Admin Access

After seeding or creating your first user, log in at `/login` and navigate to `/admin/dashboard`.

To create an admin user:

```bash
php artisan tinker
```

```php
$user = new \App\Models\User();
$user->first_name = 'Admin';
$user->last_name = 'User';
$user->username = 'admin';
$user->email = 'admin@bg-technical.com';
$user->password = bcrypt('password');
$user->is_admin = true;
$user->is_staff = true;
$user->is_active = true;
$user->save();
```

---

## Project Structure

```
BG-Technical/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/          ← Admin CRUD controllers (domain-organized)
│   │   │   │   └── Company/
│   │   │   │       ├── AwardController.php
│   │   │   │       └── RecognitionController.php
│   │   │   └── ...
│   │   └── Requests/
│   │       └── Admin/
│   │           └── Company/    ← Form validation requests
│   ├── Models/
│   │   ├── User.php
│   │   ├── Company/            ← Domain-organized models
│   │   ├── Cms/
│   │   ├── Faq/
│   │   ├── Gallery/
│   │   ├── Geography/
│   │   ├── Hr/
│   │   ├── Lead/
│   │   ├── Project/
│   │   └── Service/
│   └── ...
├── config/                     ← Application configuration
├── database/
│   ├── migrations/             ← Database schema
│   └── seeders/                ← Sample data
├── public/
│   ├── images/                 ← Static site images
│   └── storage/ → storage/app/public  ← User uploads symlink
├── resources/
│   ├── views/
│   │   ├── admin/              ← Admin dashboard views (domain-organized)
│   │   └── public/             ← Public website views
│   └── ...
├── routes/
│   ├── web.php                 ← Web routes (public + admin)
│   └── auth.php                ← Authentication routes
├── storage/
│   └── app/public/
│       ├── awards/             ← Award uploads
│       └── recognitions/       ← Recognition uploads
└── ...
```

---

## Admin Panel

The admin panel is accessible at `/admin` routes (requires admin auth). Built with **AdminLTE 4**.

| Section | Resources | Models |
|---------|-----------|--------|
| Company → Settings | Company details & profiles | `CompanyDetail`, `CompanyProfile` |
| Company → Awards | Award CRUD | `Award` |
| Company → Recognitions | Recognition CRUD | `Recognition` |
| Projects → Projects | Project CRUD | `Project`, `ProjectImage` |
| Projects → Clients | Client CRUD | `Client` |
| Projects → Partners | Partner CRUD | `Partner` |
| Projects → Testimonials | Testimonial CRUD | `Testimonial` |
| Services | Service CRUD | `Service`, `ServiceProcess` |
| CMS → Authors | Author CRUD | `Author` |
| CMS → Blog | Article CRUD | `Article`, `Paragraph` |
| Gallery | Gallery CRUD | `GalleryItem` |
| FAQ | FAQ categories & questions | `FaqCategory`, `FaqQuestion` |
| Leads | Lead listing & detail | `Lead`, `Newsletter` |
| HR → Staff | Staff CRUD | `Staff` |
| HR → Managers | Manager CRUD | `Manager` |
| System → Users | User CRUD | `User` |

---

## Useful Commands

```bash
# Development
npm run dev                  # Vite dev server with hot-reload
npm run build                # Build production assets

# Laravel
php artisan migrate          # Run migrations
php artisan migrate:fresh    # Drop all tables & re-run migrations
php artisan make:model       # Create a new model
php artisan route:list       # List all routes
php artisan tinker           # Interactive PHP shell
php artisan storage:link     # Create public storage symlink

# Testing
php artisan test             # Run all tests
```

---

## License

Proprietary — BGT Technical Limited. All rights reserved.
