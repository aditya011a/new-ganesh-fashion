# New Ganesh Fashion

[![Live Demo](https://img.shields.io/badge/Live-Demo-brightgreen?style=for-the-badge)](https://newganesh.site.je)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-F7DF1E?style=for-the-badge&logo=javascript&logoColor=black)
[![GitHub](https://img.shields.io/badge/GitHub-Repository-181717?style=for-the-badge&logo=github)](https://github.com/aditya011a/new-ganesh-fashion)


A PHP and MySQL clothing e-commerce website with a customer storefront and an administrative management panel.

**Live demo:** https://newganesh.site.je  
**Repository:** https://github.com/aditya011a/new-ganesh-fashion

> This repository is a sanitized showcase copy. Production database credentials, production database dumps, and Git metadata are not included in the clean archive.

## Features

### Storefront
- Responsive storefront and mobile navigation
- Homepage hero slider, category browsing, and new-arrival sections
- Product catalog with category filtering and keyword search
- Product quick view with image gallery
- Product size and quantity selection
- Shopping cart with quantity updates and item removal
- Wishlist management
- Checkout with Cash on Delivery and shipping-address entry
- Customer registration, login, profile update, and order history
- Contact form and About/Reviews page

### Admin panel
- Admin login and account/profile management
- Dashboard summaries for orders, products, users, administrators, and messages
- Product creation, editing, deletion, category assignment, image uploads, and new-arrival flag
- Order status management
- User-account management
- Customer-message management

## Technology stack

- **Server-side:** PHP (PDO)
- **Database:** MySQL / MariaDB
- **Client-side:** HTML5, CSS3, vanilla JavaScript
- **UI libraries:** Swiper 8, Font Awesome 6.1.1, Google Fonts (Nunito)
- **Local environment:** XAMPP, WAMP, Laragon, or another PHP + MySQL stack

## Requirements

- PHP 7.4+ with `pdo_mysql` enabled (PHP 8.x recommended)
- MySQL 5.7+ / MySQL 8 or compatible MariaDB
- Apache or another configured PHP-capable web server

## Local setup

### 1. Clone the repository

```bash
git clone https://github.com/aditya011a/new-ganesh-fashion.git
cd new-ganesh-fashion
```

Place the project in your web server's document root, such as `C:\xampp\htdocs\new-ganesh-fashion`.

### 2. Create the database

Start Apache and MySQL, then import `database/schema.sql` using phpMyAdmin or the MySQL CLI:

```bash
mysql -u root -p < database/schema.sql
```

The schema creates the `shop_db` database and its tables. It contains no production customer records or production credentials.

### 3. Configure the database connection

The real `components/connect.php` is intentionally excluded from version control. Copy the example file:

```bash
cp components/connect.example.php components/connect.php
```

On Windows, you can copy it manually in File Explorer if `cp` is unavailable. Edit `components/connect.php` and enter your **local** database name, username, and password. Never commit this file.

### 4. Run the application

With the project under your web root, visit:

- Storefront: `http://localhost/new-ganesh-fashion/`
- Admin login: `http://localhost/new-ganesh-fashion/admin/admin_login.php`

Create a local test admin account using your own local credentials and the application's expected schema. Do not reuse production credentials.

## Project structure

```text
.
├── admin/                 # Admin pages and management workflows
├── components/             # Shared headers, connection template, and helpers
├── css/                    # Stylesheets
├── database/
│   └── schema.sql          # Sanitized schema only
├── images/                 # Storefront and product assets
├── js/                     # Client-side scripts
├── home.php                # Storefront homepage
├── shop.php                # Product catalog
├── cart.php                # Shopping cart
├── wishlist.php             # Wishlist
├── checkout.php             # Checkout flow
└── README.md
```

## Screenshots

Screenshots are not currently included in this repository. Add verified screenshots under `docs/screenshots/` and link them here when available.

## Security and known technical debt

- **Legacy password hashing:** The current application schema/code uses SHA-1 for password checks. SHA-1 is not suitable for password storage. Before production use, migrate to PHP `password_hash()` and `password_verify()` with a secure re-hash strategy.
- Review authorization, input validation, file-upload restrictions, CSRF protection, and session handling before deploying changes.
- Use environment-specific credentials and never commit `components/connect.php`, `.env` files, SQL dumps, backups, or real customer data.
- The repository is a portfolio/demo project; audit and harden it before treating it as production-ready.

## Future improvements

- Migrate password storage to modern password hashing
- Add automated tests and deployment documentation
- Add verified UI screenshots and a demo-data setup script
- Improve accessibility and form validation
