# MarketNest — Secure E-Commerce and Digital Storefront

A full-stack e-commerce web application built with PHP, MySQL, and Bootstrap 5.  
Developed for Advanced Web Programming (Part 3) at Thompson Rivers University.

**Team:** Daniel & [Teammate Name]  
**Course:** Advanced Web Programming  

---

## How We Developed the Application

We followed a 3-tier architecture:

1. **Presentation layer** — PHP pages + Bootstrap 5 (CDN). Each page shows data to the user.
2. **Application logic layer** — PHP action files in `actions/` handle form submissions, validate input, and talk to the database.
3. **Data layer** — MySQL database accessed through PDO (PHP Data Objects) with prepared statements to prevent SQL injection.

We started by designing the 10-table database schema, then built the customer-facing pages (login, register, products, cart, checkout), and finally built the admin panel.

Sessions control login state. A "Remember Me" cookie (`mn_remember`) keeps users logged in for 30 days. Passwords are stored as bcrypt hashes using PHP's `password_hash()` / `password_verify()`.

---

## Database Structure (10 Tables)

Every table includes three required fields:
- **Unique ID** — `AUTO_INCREMENT` primary key
- **CreatedAt** — `TIMESTAMP DEFAULT current_timestamp()` (set automatically)
- **CreatedBy** — `VARCHAR(100)` recording who created the record (e.g. `'admin'`, `'self-registration'`, `'customer'`)

| # | Table | Purpose |
|---|-------|---------|
| 1 | `user` | Customer accounts (name, email, hashed password) |
| 2 | `admins` | Admin accounts — separate from customers |
| 3 | `admin_settings` | Site-wide config (site name, currency, tax rate) |
| 4 | `category` | Product categories (Electronics, Clothing, etc.) |
| 5 | `products` | Items for sale (name, price, stock, description) |
| 6 | `inventory` | Stock levels tracked separately per product |
| 7 | `orders` | One row per order placed by a customer |
| 8 | `order_items` | Individual products inside each order |
| 9 | `addresses` | Saved shipping addresses for users |
| 10 | `cart` | Persistent shopping cart (one row per product per user) |

**Key relationships (foreign keys):**
- `products` → `category` (by category name)
- `inventory` → `products` (one stock row per product)
- `orders` → `user` (which customer placed it)
- `order_items` → `orders` + `products`
- `addresses` → `user`
- `cart` → `user` + `products`

---

## Structure of the Webpages

```
marketnest/
│
├── index.php               # Home page — featured products + categories
├── products.php            # Product listing with search, filter, sort
├── product-detail.php      # Single product page, add to cart
├── cart.php                # Shopping cart (uses browser localStorage)
├── checkout.php            # Checkout form — requires login
├── order-confirmation.php  # Shown after a successful order
├── order-history.php       # Customer's past orders — requires login
├── login.php               # Customer login (with Remember Me cookie)
├── register.php            # Customer registration
├── profile.php             # Update personal info, change password, add address
├── reset-password.php      # Forgot password page
│
├── admin/
│   ├── login.php           # Admin-only login
│   ├── dashboard.php       # Live stats: orders, revenue, customers, products
│   ├── products.php        # Manage products (add, edit, delete)
│   ├── orders.php          # View and update order statuses
│   └── inventory.php       # Bulk-update stock levels, export CSV
│
├── actions/                # Form handlers — no HTML output, redirect on result
│   ├── auth/
│   │   ├── login.php       # Verifies email+password, starts session
│   │   ├── register.php    # Creates new user, auto-login
│   │   └── logout.php      # Destroys session, clears cookie
│   ├── admin/
│   │   ├── login.php       # Admin login
│   │   ├── logout.php      # Admin logout
│   │   ├── product-add.php     # INSERT new product + inventory row
│   │   ├── product-update.php  # UPDATE product + inventory
│   │   ├── product-delete.php  # DELETE product (cascades to inventory)
│   │   ├── order-status.php    # UPDATE orders.status
│   │   ├── inventory-bulk.php  # Bulk UPDATE stock levels
│   │   ├── inventory-export.php # Send CSV download
│   │   └── orders-export.php   # Send CSV download
│   ├── orders/
│   │   └── place.php       # INSERT order + order_items from cart JSON
│   └── profile/
│       ├── update.php          # UPDATE user name/phone
│       ├── change-password.php # Verify old hash, save new hash
│       └── add-address.php     # INSERT address
│
├── config/
│   ├── db.php              # PDO connection — returns singleton $pdo
│   └── auth.php            # Session helpers: requireLogin(), requireAdmin()
│
├── includes/
│   ├── header.php          # Navbar — session-aware (shows name/logout when logged in)
│   ├── footer.php          # Footer
│   ├── admin_header.php    # Admin navbar + requireAdmin() guard
│   └── admin_footer.php    # Admin footer
│
└── assets/
    ├── css/style.css       # Custom styles (Bootstrap is loaded from CDN)
    └── js/main.js          # Cart logic using localStorage
```

---

## Tools and Languages Used

| Tool / Language | Purpose |
|-----------------|---------|
| **PHP 8+** | Server-side logic, session management, database queries |
| **MySQL** | Relational database — all 10 tables |
| **PDO (PHP Data Objects)** | Database access with prepared statements |
| **Bootstrap 5** | Front-end styling (loaded from CDN — no install needed) |
| **JavaScript / localStorage** | Cart stored in browser, sent to PHP as JSON on checkout |
| **HTML5 / CSS3** | Page structure and custom styles |
| **XAMPP** | Local development server (Apache + MySQL + PHP) |
| **phpMyAdmin** | Database management UI (included with XAMPP) |
| **Git / GitHub** | Version control and project submission |

---

## Setup and Deployment (Local with XAMPP)

### Requirements
- [XAMPP](https://www.apachefriends.org/) (includes Apache, MySQL, PHP)
- A web browser

### Steps

1. **Install XAMPP** and start the **Apache** and **MySQL** modules from the XAMPP Control Panel.

2. **Copy the project** into your XAMPP web root:
   ```
   C:\xampp\htdocs\marketnest\      (Windows)
   /Applications/XAMPP/htdocs/marketnest/   (Mac)
   ```

3. **Import the database:**
   - Open `http://localhost/phpmyadmin` in your browser
   - Click **New** in the left sidebar → name the database `marketnest` → click **Create**
   - Select the `marketnest` database, click the **SQL** tab
   - Open `marketnest.sql`, copy all of it, paste it in, and click **Go**

4. **Open the site:**
   - Customer side: `http://localhost/marketnest/`
   - Admin panel: `http://localhost/marketnest/admin/login.php`
     - Username: `admin` | Password: `admin123`

### Key config file
`config/db.php` contains the database connection. The defaults match XAMPP:
```php
$host = 'localhost';
$db   = 'marketnest';
$user = 'root';
$pass = '';          // XAMPP default has no password
```
Change these if your setup is different.
