# New Ganesh Fashion — Clothing E-Commerce Website

A PHP and MySQL clothing e-commerce storefront and admin management panel for **New Ganesh Fashion**.

## Live Demo

- **Production Website:** [https://newganesh.site.je](https://newganesh.site.je)

> **Security Note:** Production database credentials (`components/connect.php`) and production SQL database dumps are intentionally excluded from this public repository.

---

## Features

### Customer Storefront
- **Responsive Navigation & Header:** Sticky header with live wishlist/cart item counters, account dropdown (`Login` / `Register` / `Update Profile` / `Logout`), and collapsible mobile drawer (`components/user_header.php`, `css/style.css`).
- **Homepage (`home.php`):**
  - Hero banner slider (Swiper 8) linking to category collections
  - Store benefits strip (cashback, returns, shipping highlights)
  - Shop by Category grid (`T-Shirts`, `Premium Outwear`, `Jackets`, `Shirts`, `Pants`, `Accessories`)
  - New Arrivals product grid with size selector (`S`, `M`, `L`, `XL`), Quick View, and Add to Cart
  - Latest Products auto-scrolling carousel
- **Shop & Discovery:**
  - Full product catalog (`shop.php`) with mobile 2-column responsive product grid, wishlist toggle, size selection, quantity selector, and Add to Cart
  - Category filtering (`category.php`) and keyword search (`search_page.php`)
  - Product Quick View (`quick_view.php`) with 3-image thumbnail gallery slider, size/quantity selection, Add to Cart/Wishlist, and Similar Products
- **Cart, Wishlist & Checkout:**
  - Wishlist management (`wishlist.php`) with individual/bulk delete
  - Shopping Cart (`cart.php`) with quantity update, item deletion, clear-all, and live subtotals/grand total
  - Checkout (`checkout.php`) supporting Cash on Delivery (`cash on delivery`) and shipping address entry
  - Customer Order History (`orders.php`), Contact form (`contact.php`), About & Reviews page (`about.php`)
- **Customer Accounts:** Registration (`user_register.php`), login (`user_login.php`), and profile/password update (`update_user.php`).

### Admin Panel (`/admin`)
- **Admin Auth & Accounts:** Login (`admin/admin_login.php`), register new admin (`admin/register_admin.php`), manage admins (`admin/admin_accounts.php`), and update profile (`admin/update_profile.php`).
- **Dashboard (`admin/dashboard.php`):** Summary cards for pending/completed order totals, total orders, products, users, admins, and messages.
- **Product Management (`admin/products.php`, `admin/update_product.php`):** Add, update, and delete products with 3 image uploads, category assignment, and `is_new_arrival` toggle.
- **Orders, Users & Messages:** Update order `payment_status` (`pending` / `completed`) or delete orders (`admin/placed_orders.php`), remove user accounts (`admin/users_accounts.php`), and view/delete customer inquiries (`admin/messages.php`).

---

## Technologies Used

- **Backend:** PHP 8.x (PDO with prepared statements for most queries; session-based auth)
- **Database:** MySQL / MariaDB
- **Frontend:** HTML5, CSS3 (Flexbox, CSS Grid, Media Queries), Vanilla JavaScript
- **CDN Libraries:** Swiper 8, Font Awesome 6.1.1, Google Fonts (`Nunito`)

---

## Requirements

- **PHP:** 7.4+ or 8.x with `pdo_mysql` extension enabled
- **Database:** MySQL 5.7+ / 8.0+ or MariaDB 10.x
- **Web Server:** Apache (e.g., XAMPP, Laragon, WAMP) or PHP built-in/Nginx server

---

## Local Setup & Installation

### 1. Clone the Repository
```bash
git clone https://github.com/aditya011a/new-ganesh-fashion.git
cd new-ganesh-fashion
```
Place the project inside your web server's document root (for example, `C:\xampp\htdocs\new-ganesh-fashion`).

### 2. Create the Database & Import the Sanitized Schema
1. Start **Apache** and **MySQL** in your local stack (such as XAMPP Control Panel).
2. Open **phpMyAdmin** (`http://localhost/phpmyadmin`) or the MySQL CLI.
3. Import [`database/schema.sql`](database/schema.sql), which creates the `shop_db` database and all 7 required tables (`admins`, `users`, `products`, `cart`, `wishlist`, `orders`, `messages`) with no production data or secrets:
   ```bash
   mysql -u root -p < database/schema.sql
   ```
4. *(Optional)* To test immediately with sample products and a local admin login, uncomment the sample `INSERT` statements at the bottom of `database/schema.sql` (or create your own admin row in `admins` using `SHA1('your_local_password')`).

### 3. Configure Database Connection
`components/connect.php` is intentionally excluded from Git and listed in `.gitignore`. Create your local copy from the sanitized template:

```bash
cp components/connect.example.php components/connect.php
```

Edit `components/connect.php` with your **local** MySQL settings:
```php
$dsn = "mysql:host=localhost;dbname=shop_db;charset=utf8mb4";
// Set your local DB username (e.g. 'root') and password
```

### 4. Run Locally
- Open your browser and visit:
  - Storefront: `http://localhost/new-ganesh-fashion/home.php` (or `/` via `index.php`)
  - Admin Panel: `http://localhost/new-ganesh-fashion/admin/admin_login.php`

---

## Screenshots

- **Storefront (`home.php`, `shop.php`, `quick_view.php`):** Responsive mobile (`320px–480px`), tablet (`768px`), and desktop (`1280px+`) views.
- *(Add captured screenshots under `docs/screenshots/` and embed them here as desired.)*
