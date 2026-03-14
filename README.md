# Boost-Sociale SMM Panel

Boost-Sociale is a complete SMM Panel built with **PHP, MySQL, HTML, CSS, and JavaScript**. It supports registration/login, wallet and funds workflow, order placement via reseller API, order status tracking, and an admin dashboard.

## Features

### User Area
- Registration and login via email or username (secure password hashing)
- Dashboard with balance, total orders, total spent
- Wallet add-funds request flow
- Service listing page
- New order form (service + link + quantity)
- Order history with API status sync
- Contact page

### API Integration
- Provider API URL: `https://blesspanel.store/api/v2.php`
- Uses actions:
  - `services` for automatic service sync
  - `add` for placing new orders
  - `status` for checking order status

### Admin Panel
- Manage users and edit wallet balances
- View all orders
- Manage services and selling prices
- Sync services from provider API with automatic upsert and +30% profit margin
- Add/manage API providers and set default provider
- Review and approve add-funds requests
- View panel statistics

## Tech Stack
- PHP 8+
- MySQL 5.7+/8+
- HTML/CSS/JavaScript

## Installation

1. **Clone or copy files** into your web root.
2. **Create database and tables**:
   ```bash
   mysql -u root -p < sql/schema.sql
   ```
3. **Update database credentials** in `config.php`:
   - `DB_HOST`
   - `DB_NAME`
   - `DB_USER`
   - `DB_PASS`
4. Ensure PHP extensions are enabled:
   - `pdo_mysql`
   - `curl`
5. Start local server (optional):
   ```bash
   php -S 0.0.0.0:8000
   ```
6. Open in browser:
   - `http://localhost:8000`

## Default Super Admin Login
- Name: `Admin Boost-Sociale`
- Username: `admin`
- Email: `admin@boost-sociale.com`
- Password: `admin123`
- Role: `super_admin`

> Change the default admin password immediately after first login.

## Security Notes
- Passwords are hashed with `password_hash()`.
- SQL injection protection via prepared statements.
- Sessions regenerated on login.
- Basic route guards for user/admin pages.

## Project Structure

- `config.php` – app/database/API config
- `includes/` – shared helpers/layout
- `admin/` – admin dashboard pages
- `assets/` – CSS/JS
- `sql/schema.sql` – database schema + seed data


### Database Update for Existing Installations (Admin Account Upgrade)
If your database already exists, run:

```sql
ALTER TABLE users
  ADD COLUMN username VARCHAR(50) NULL AFTER name,
  ADD COLUMN role VARCHAR(40) NOT NULL DEFAULT 'user' AFTER is_admin;

UPDATE users
SET username = 'admin', name = 'Admin Boost-Sociale', role = 'super_admin'
WHERE email = 'admin@boost-sociale.com';

ALTER TABLE users
  MODIFY COLUMN username VARCHAR(50) NOT NULL,
  ADD UNIQUE KEY uniq_users_username (username);
```


### Service Sync Script (Backend)
A secure CLI script is available to automatically import/update provider services:

```bash
php scripts/sync-services.php
```

What it does:
- Calls provider API with `action=services`
- Imports all services into local `services` table
- Updates existing services if they already exist
- Stores: service id, name, category, provider rate, min/max, and type
- Applies automatic margin `+30%` to selling price (`price_per_1000`)

### Database Update for Existing Installations (Service Sync Upgrade)
Run this migration if `service_type` column does not exist:

```sql
ALTER TABLE services
  ADD COLUMN service_type VARCHAR(60) NOT NULL DEFAULT 'default' AFTER max_qty;
```


## Deployment

### GitHub (recommended)
1. Push repository to GitHub.
2. Configure environment-specific DB credentials in `config.php` on server.
3. Import `sql/schema.sql` in production MySQL.

### Vercel / Netlify note
This project is a **PHP + MySQL backend application**. Vercel/Netlify are optimized for static/Jamstack apps and do not natively host this full stack app without extra serverless adaptation.

For production, use a PHP host (cPanel, VPS, Render, Railway, or Docker host) with MySQL.

### Pre-deploy checklist
- Update DB credentials and admin password
- Enable HTTPS
- Verify write permissions for upload directories
- Run `php scripts/sync-services.php` after provider setup
