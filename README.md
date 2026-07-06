# PerPPC CRM

A PPC (Pay-Per-Click) CRM dashboard for managing Google Ads and Meta/Facebook Ads campaigns, tracking spending, leads, and cost-per-lead metrics with Zoho CRM integration.

## Tech Stack

- **Backend:** Laravel 9 (PHP 8.0+)
- **Frontend:** Blade templates + Vite + Tailwind CSS
- **Database:** MySQL
- **Auth:** Session-based with role permissions

## Project Schematic

```
perppc-crm/
|
|-- app/
|   |-- Http/
|   |   |-- Controllers/
|   |   |   |-- HomeController.php          # Auth, CRUD for Google/Meta data, user management
|   |   |   |-- AnalyticsController.php     # Google Analytics charts & filtering
|   |   |   |-- MetaController.php          # Meta Analytics charts & filtering
|   |   |   |-- dashboardController.php     # Dashboard overview data
|   |   |   |-- AddingCompany.php           # Company CRUD
|   |   |   |-- Lead.php                    # Zoho CRM lead integration
|   |   |-- Middleware/
|   |       |-- checkUserLogin.php          # Auth guard middleware
|   |
|   |-- Models/
|       |-- User.php                        # Users table (auth)
|       |-- UserPermissions.php             # user_permissions_rules table (roles: 0=User, 10=Editor, 15=Admin)
|       |-- CompanyModel.php                # companiesTable (client companies)
|       |-- googlePerMonth.php              # google_per_month (monthly Google Ads data)
|       |-- GooglePerDay.php                # google_per_days (daily Google Ads data)
|       |-- MetaPerMonth.php                # meta_per_months (monthly Meta Ads data)
|       |-- MetaPerDay.php                  # meta_per_day (daily Meta Ads data)
|       |-- RefreshModel.php                # refreshToken (Zoho API tokens)
|
|-- database/
|   |-- migrations/                         # 11 migration files
|   |-- seeders/
|       |-- DatabaseSeeder.php              # Master seeder
|       |-- UserSeeder.php                  # Demo users (admin/editor/viewer)
|       |-- CompanySeeder.php               # 9 sample companies
|       |-- GooglePerMonthSeeder.php        # 12 monthly Google records
|       |-- GooglePerDaySeeder.php          # 40 daily Google records
|       |-- MetaPerMonthSeeder.php          # 12 monthly Meta records
|       |-- MetaPerDaySeeder.php            # 40 daily Meta records
|
|-- resources/views/components/pages/       # Blade views
|   |-- page-login.blade.php               # Login page
|   |-- page-register.blade.php            # Registration (disabled)
|   |-- page-dashboard.blade.php           # Main dashboard
|   |-- page-google-per-month.blade.php    # Google monthly data
|   |-- page-google-per-day.blade.php      # Google daily data
|   |-- page-meta-per-month.blade.php      # Meta monthly data
|   |-- page-meta-per-day.blade.php        # Meta daily data
|   |-- page-analytics-google.blade.php    # Google analytics charts
|   |-- page-analytics-meta.blade.php      # Meta analytics charts
|   |-- page-user-permission.blade.php     # User permission management
|   |-- page-company.blade.php             # Company management
|
|-- routes/
|   |-- web.php                            # All web routes
```

### Database Schema

```
+------------------+       +------------------------+
|     users        |       |  user_permissions_rules |
+------------------+       +------------------------+
| id (PK)          |<----->| id (PK)                |
| name             |       | rule (string)           |
| email (unique)   |       | permission_id (int)     |
| password (hash)  |       | user_id (FK -> users)   |
| remember_token   |       +------------------------+
| created_at       |
| updated_at       |
+------------------+

+------------------+       +------------------+
| companiesTable   |       | google_per_month |
+------------------+       +------------------+
| id (PK)          |       | id (PK)          |
| company (string) |       | date             |
| created_at       |       | title            |
| updated_at       |       | harcama_turk_lirasi (float)
+------------------+       | lead_sayisi (int)|
                           | lead_maliyeti (float)
                           | created_at / updated_at
                           +------------------+

+------------------+       +------------------+
| google_per_days  |       | meta_per_months  |
+------------------+       +------------------+
| id (PK)          |       | id (PK)          |
| date             |       | date             |
| hesap (string)   |       | title            |
| maliyet (float)  |       | Harcama (float)  |
| lead_sayisi (int)|       | lead_sayisi_zoho |
| lead_maliyeti    |       | lead_sayisi_facebook
+------------------+       | lead_maliyeti    |
                           | created_at / updated_at
                           +------------------+

+------------------+       +------------------+
| meta_per_day     |       | refreshToken     |
+------------------+       +------------------+
| id (PK)          |       | id (PK)          |
| date             |       | access_token     |
| hesap (string)   |       | api_domain       |
| maliyet (float)  |       | token_type       |
| lead_sayisi_zoho |       | expires_in       |
| lead_sayisi      |       +------------------+
| Zoho_Meta_Farki  |
| lead_maliyeti    |
+------------------+
```

### User Roles

| permission_id | Role   | Access Level                    |
|---------------|--------|---------------------------------|
| 0             | User   | View only                       |
| 10            | Editor | View + Edit data                |
| 15            | Admin  | Full access + user management   |

## Quick Setup

```bash
# 1. Clone the repo
git clone <repo-url>
cd perppc-crm

# 2. Install dependencies
composer install

# 3. Copy .env and configure database
cp .env.example .env
php artisan key:generate

# 4. Configure your MySQL connection in .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=perppc_crm
DB_USERNAME=root
DB_PASSWORD=

# 5. Run migrations and seed demo data
php artisan migrate:fresh --seed

# 6. Start the server
php artisan serve
```

## Demo Credentials

| Role    | Email               | Password |
|---------|---------------------|----------|
| Admin   | admin@demo.com      | password |
| Editor  | editor@demo.com     | password |
| Viewer  | viewer@demo.com     | password |

## Features

- **Dashboard** — Overview of Google & Meta ad performance
- **Google Ads** — Monthly and daily spend, leads, cost-per-lead tracking
- **Meta/Facebook Ads** — Monthly and daily spend, Zoho vs Facebook lead discrepancy tracking
- **Analytics** — Chart-based and list-based analytics with year/category filtering
- **Companies** — Manage client companies
- **User Management** — Role-based access control (Admin/Editor/Viewer)
- **Zoho CRM Integration** — Lead data from Zoho API

## License

MIT License
