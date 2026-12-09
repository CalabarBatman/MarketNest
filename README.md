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

**Sessions and cookies:**
- PHP sessions (`$_SESSION`) control login state. Customers (`user_id`) and admins (`admin_id`) use separate session keys, so a customer login never grants admin access. The session ID is regenerated on login to prevent session fixation.
- Ticking **Remember me** on the login page sets a signed `mn_remember` cookie that lasts 30 days. On later visits, `config/auth.php` checks the cookie's HMAC signature and logs the customer back in automatically. The signature includes the user's password hash, so changing the password invalidates old cookies. The cookie is `HttpOnly` and is deleted on logout.

**Password reset:** "Forgot your password?" creates a signed reset link that expires after 1 hour and stops working once the password is changed. It is sent with PHP `mail()`. Because XAMPP has no mail server by default, the `show_reset_links` admin setting (demo mode, on by default) also shows the link on screen. Turn it off in admin Settings once email is configured, otherwise anyone who knows a customer's email could reset their password.

**Stock handling:** stock is stored in `products.stock` (shown in the shop) and in `inventory` (stock + status for the admin Inventory page). `config/inventory.php` updates both together. Placing an order checks there is enough stock and reduces it in the same database transaction.

**Security:** passwords are stored as bcrypt hashes (`password_hash()` / `password_verify()`), every query uses PDO prepared statements, all output is escaped with `htmlspecialchars()`, order prices are read from the database rather than trusted from the browser, and uploaded product images are checked for file type and size.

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
| 3 | `admin_settings` | Site-wide config (site name, currency, tax rate, contact email) — edited on the admin Settings page |
| 4 | `category` | Product categories (Electronics, Clothing, etc.) |
| 5 | `products` | Items for sale (name, price, stock, description, image) |
| 6 | `inventory` | Stock levels tracked separately per product |
| 7 | `orders` | One row per order placed by a customer |
| 8 | `order_items` | Individual products inside each order |
| 9 | `addresses` | Saved shipping addresses for users |
| 10 | `cart` | Saved shopping cart for logged-in customers (one row per product per user) |

**Key relationships (foreign keys):**
- `products` → `category` (by category name)
- `inventory` → `products` (one stock row per product)
- `orders` → `user` (which customer placed it)
- `order_items` → `orders` + `products`
- `addresses` → `user`
- `cart` → `user` + `products`

**Where each table appears in the interface:**

| Table | Pages that read or write it |
|-------|-----------------------------|
| `user` | register.php, login.php, profile.php, reset-password.php, checkout.php (pre-fill), admin dashboard (customer count) |
| `admins` | admin/login.php; logged-in admin's name shown in the admin navbar and saved as CreatedBy on records they create |
| `admin_settings` | admin/settings.php (view, edit, add); site name and contact email shown in the store's navbar and footer; `show_reset_links` controls password-reset demo mode |
| `category` | admin/categories.php (add, rename, delete); home page category tiles, shop filter sidebar, admin product form dropdown |
| `products` | Home, shop, product detail, admin products (add / edit / delete / image upload) |
| `inventory` | admin/inventory.php (bulk update, status, CSV export); kept in sync by the product forms and by checkout |
| `orders` | checkout (insert), My Orders, admin orders (status update, CSV export), admin dashboard |
| `order_items` | checkout (insert), "View items" on My Orders and on admin orders |
| `addresses` | profile.php (view and add addresses) |
| `cart` | cart.php, product detail "Add to Cart", checkout — saved through actions/cart/sync.php for logged-in customers |

---

## Structure of the Webpages

```
marketnest/
│
├── index.php               # Home page — featured products + categories
├── products.php            # Product listing with search, filter, sort
├── product-detail.php      # Single product page, add to cart
├── cart.php                # Shopping cart (saved to the cart table when logged in)
├── checkout.php            # Checkout form — requires login
├── order-confirmation.php  # Shown after a successful order
├── order-history.php       # Customer's past orders — requires login
├── login.php               # Customer login (with Remember Me cookie)
├── register.php            # Customer registration
├── profile.php             # Update personal info, change password, add address
├── reset-password.php      # Forgot password: request a link, then set a new password
│
├── admin/
│   ├── login.php           # Admin-only login
│   ├── dashboard.php       # Live stats: orders, revenue, customers, products
│   ├── products.php        # Manage products (add, edit, delete, image upload)
│   ├── categories.php      # Add, rename and delete categories
│   ├── orders.php          # View and update order statuses
│   ├── inventory.php       # Bulk-update stock levels, export CSV
│   └── settings.php        # View, edit and add admin_settings rows
│
├── actions/                # Form handlers — no HTML output, redirect on result
│   ├── auth/
│   │   ├── login.php       # Verifies email+password, starts session
│   │   ├── register.php    # Creates new user, auto-login
│   │   ├── logout.php      # Destroys session, clears cookie
│   │   ├── reset-request.php # Creates a signed password-reset link
│   │   └── reset-confirm.php # Checks the link and saves the new password
│   ├── admin/
│   │   ├── login.php       # Admin login
│   │   ├── logout.php      # Admin logout
│   │   ├── product-add.php     # INSERT new product + inventory row
│   │   ├── product-update.php  # UPDATE product + inventory
│   │   ├── product-delete.php  # DELETE product (blocked if it has past orders)
│   │   ├── category-save.php   # INSERT or rename a category
│   │   ├── category-delete.php # DELETE an unused category
│   │   ├── inventory-update.php # Set stock for one product
│   │   ├── order-status.php    # UPDATE orders.status
│   │   ├── inventory-bulk.php  # Bulk UPDATE stock levels (products + inventory)
│   │   ├── inventory-export.php # Send CSV download
│   │   ├── orders-export.php   # Send CSV download
│   │   ├── settings-update.php # UPDATE admin_settings values
│   │   └── settings-add.php    # INSERT a new setting
│   ├── cart/
│   │   └── sync.php        # Saves the logged-in customer's cart to the cart table (JSON)
│   ├── orders/
│   │   └── place.php       # INSERT order + order_items (prices from DB), reduces stock, empties the cart
│   └── profile/
│       ├── update.php          # UPDATE user name/phone
│       ├── change-password.php # Verify old hash, save new hash
│       └── add-address.php     # INSERT address
│
├── config/
│   ├── db.php              # PDO connection — returns singleton $pdo
│   ├── auth.php            # Sessions, remember-me cookie, requireLogin(), requireAdmin()
│   ├── settings.php        # getSetting() — reads admin_settings
│   ├── inventory.php       # setProductStock() — keeps products.stock and inventory in sync
│   └── reset.php           # Signed password-reset tokens
│
├── includes/
│   ├── header.php          # Navbar — session-aware (shows name/logout when logged in)
│   ├── footer.php          # Footer
│   ├── admin_header.php    # Admin navbar + requireAdmin() guard
│   └── admin_footer.php    # Admin footer
│
└── assets/
    ├── css/style.css       # Custom styles (Bootstrap is loaded from CDN)
    ├── js/main.js          # Cart logic (localStorage for guests, synced to DB when logged in)
    └── images/products/    # Uploaded product images
```

---

## Tools and Languages Used

| Tool / Language | Purpose |
|-----------------|---------|
| **PHP 8+** | Server-side logic, session management, database queries |
| **MySQL** | Relational database — all 10 tables |
| **PDO (PHP Data Objects)** | Database access with prepared statements |
| **Bootstrap 5** | Front-end styling (loaded from CDN — no install needed) |
| **JavaScript (fetch, localStorage)** | Cart handling: kept in the browser for guests, synced to the database for logged-in customers |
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

4. **Make sure the upload folder is writable:** `assets/images/products/` must exist and be writable by Apache (it is by default on XAMPP for Windows).

5. **Open the site:**
   - Customer side: `http://localhost/marketnest/`
   - Admin panel: `http://localhost/marketnest/admin/login.php`

### Test accounts
| Role | Login | Password |
|------|-------|----------|
| Admin | `admin` | `admin123` |
| Customer | Create one on the Register page | — |

### Key config files
`config/db.php` contains the database connection. The defaults match XAMPP:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'marketnest');
define('DB_USER', 'root');
define('DB_PASS', '');   // XAMPP default has no password
```
Change these if your setup is different.

`config/auth.php` contains `MN_COOKIE_SECRET`, the key used to sign the remember-me cookie. Replace it with your own long random string before deploying anywhere public.
