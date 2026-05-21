# 🚨 Disaster Management Awareness & Preparedness Portal
**SIH1462 | 2023 | Ministry of Home Affairs | Software**

A fully-featured Laravel MVC web application for disaster awareness, preparedness education, and community emergency response coordination.

---

## 📁 Project Directory Structure

```
disaster-management-laravel/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── HomeController.php          # Landing page & dashboard
│   │   │   ├── DisasterController.php      # Disaster types & info (Resource Controller)
│   │   │   ├── PreparednessController.php  # Preparedness guides
│   │   │   ├── AlertController.php         # Real-time alerts management
│   │   │   ├── AuthController.php          # Login / Register / Logout
│   │   │   ├── AdminController.php         # Admin dashboard
│   │   │   └── ContactController.php       # Contact & email sending
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php         # Restrict admin routes
│   │   │   └── LocaleMiddleware.php        # Language switching
│   │   └── Requests/
│   │       ├── StoreDisasterRequest.php    # Form validation (Unit V)
│   │       ├── ContactRequest.php          # Contact form validation
│   │       └── RegisterRequest.php         # Registration validation
│   ├── Models/
│   │   ├── Disaster.php                    # Disaster type model
│   │   ├── Alert.php                       # Emergency alert model
│   │   ├── Resource.php                    # Preparedness resource model
│   │   └── User.php                        # User model
│   ├── Mail/
│   │   ├── AlertNotification.php           # Email alert mailable
│   │   └── ContactMail.php                 # Contact form mailable
│   └── Providers/
│       ├── AppServiceProvider.php
│       └── RouteServiceProvider.php
├── config/
│   ├── app.php
│   ├── database.php
│   └── mail.php
├── database/
│   ├── migrations/
│   │   ├── 2023_01_01_create_users_table.php
│   │   ├── 2023_01_02_create_disasters_table.php
│   │   ├── 2023_01_03_create_alerts_table.php
│   │   └── 2023_01_04_create_resources_table.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   ├── DisasterSeeder.php
│   │   └── ResourceSeeder.php
│   └── factories/
│       └── UserFactory.php
├── lang/
│   └── en/
│       ├── messages.php                    # Localization strings
│       └── validation.php
├── public/
│   ├── css/
│   │   └── app.css                         # Compiled styles
│   ├── js/
│   │   └── app.js                          # Compiled scripts
│   └── index.php                           # Entry point
├── resources/
│   ├── views/
│   │   ├── layouts/
│   │   │   ├── app.blade.php               # Master layout
│   │   │   └── admin.blade.php             # Admin layout
│   │   ├── home/
│   │   │   └── index.blade.php             # Landing page
│   │   ├── disasters/
│   │   │   ├── index.blade.php             # All disaster types
│   │   │   ├── show.blade.php              # Single disaster detail
│   │   │   ├── create.blade.php            # Admin: add disaster
│   │   │   └── edit.blade.php              # Admin: edit disaster
│   │   ├── preparedness/
│   │   │   ├── index.blade.php             # Preparedness guides
│   │   │   └── checklist.blade.php         # Emergency checklist
│   │   ├── alerts/
│   │   │   ├── index.blade.php             # Active alerts
│   │   │   └── create.blade.php            # Admin: create alert
│   │   ├── auth/
│   │   │   ├── login.blade.php
│   │   │   └── register.blade.php
│   │   ├── admin/
│   │   │   └── dashboard.blade.php
│   │   ├── emails/
│   │   │   └── alert.blade.php             # Email template
│   │   └── contact/
│   │       └── index.blade.php
│   └── css/
│       └── app.css                         # Source styles
├── routes/
│   ├── web.php                             # Web routes
│   └── api.php                             # API routes
├── .env.example                            # Environment config template
├── composer.json                           # PHP dependencies
└── artisan                                 # Artisan CLI
```

---

## 🚀 Installation & Setup

### Prerequisites
- PHP >= 8.1
- Composer
- MySQL / phpMyAdmin
- Node.js & NPM

### Steps

```bash
# 1. Clone / download the project
cd disaster-management-laravel

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Configure your database in .env
DB_DATABASE=disaster_management
DB_USERNAME=root
DB_PASSWORD=

# 6. Run migrations
php artisan migrate

# 7. Seed the database with sample data
php artisan db:seed

# 8. Start development server
php artisan serve
```

Visit `http://localhost:8000`

---

## 📚 Laravel Concepts Covered (Units I–VI)

| Unit | Topic | Files |
|------|-------|-------|
| I | MVC, Directory Structure, Artisan | All files, `artisan` |
| II | Routing, Request, Response | `routes/web.php`, Controllers |
| III | Controllers, Blade, Advanced Routing | All Controllers, all Blade views |
| IV | URL Generation, Request Data, Emails | `ContactController.php`, `Mail/` |
| V | Form Validation, CSRF, Rules | `Requests/`, forms with `@csrf` |
| VI | Models, Migrations, CRUD, Seeding | `Models/`, `database/` |

---

## 🗄️ Database (phpMyAdmin / MySQL)

Tables:
- `users` — registered community members
- `disasters` — disaster types with descriptions & preparedness tips
- `alerts` — real-time emergency alerts by region
- `resources` — downloadable preparedness resources

