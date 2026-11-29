# GramBazar — Single-Vendor Grocery & Fresh Produce E-Commerce Platform

[![Tests](https://img.shields.io/badge/PHPUnit-13%20passed%20(58%20assertions)-brightgreen.svg)]()
[![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)]()
[![PHP](https://img.shields.io/badge/PHP-8.2%2B-blue.svg)]()
[![Tailwind CSS](https://img.shields.io/badge/Tailwind-v4.0-38bdf8.svg)]()
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)]()

**GramBazar** is a production-oriented, mobile-first single-vendor e-commerce platform built specifically for groceries, farm-fresh vegetables, organic fruits, packaged daily essentials, dairy, and household goods.

---

## 🌟 Key Highlights & Architectural Strengths

- **Single-Vendor Architecture**: Strictly designed for a single grocery store owner/operator to manage their inventory, fulfillment, delivery slots, and customer base without multi-vendor marketplace overhead.
- **Smart Unit & Weight System**:
  - **Loose Weight Produce**: Server-side weight calculation for produce (e.g., Tomatoes ₹40/kg → 250g = ₹10, 500g = ₹20, 1kg = ₹40).
  - **Packaged Variant Pricing**: Fixed package pricing (e.g., Rice 5kg Bag ₹425, Biscuits 1 packet ₹10 vs 5 packets ₹45, Oil 1L ₹145 vs 2L ₹280). Packaged goods are never calculated as loose weight.
  - **Zero Browser Price Trust**: Browser payloads can never tamper with unit prices; all calculations (subtotal, weight multipliers, delivery fee tiers, coupons, taxes) are re-evaluated strictly on the server.
- **Atomic Stock Management**: `lockForUpdate()` prevents overselling during high-volume checkout rushes. Cancelled orders automatically restock inventory with audit logs.
- **Serviceable Delivery Areas**: PIN code validation, custom delivery charges, free delivery thresholds (₹499), and customer time slot booking (e.g., 07:00 AM - 10:00 AM).
- **Comprehensive Admin Console**: Dedicated high-contrast operations dashboard for inventory inwards/spoilage, order state machine, printable tax invoices, warehouse packing slips, and CSV imports/exports.

---

## 📱 Seeded Test Accounts

The platform comes pre-seeded with full catalog items, delivery zones, promo coupons, sample orders, and pre-configured user accounts:

| Role | Email | Password | Access Level |
| :--- | :--- | :--- | :--- |
| **Store Administrator** | `admin@grambazar.com` | `Password@123` | Full Admin Console (`/admin`) |
| **Store Operations Staff** | `staff@grambazar.com` | `Password@123` | Order Fulfillment & Stock (`/admin`) |
| **Customer** | `customer@example.com` | `Password@123` | Customer Storefront (`/account`) |

---

## 🗂️ Core Technology Stack

- **Backend**: Laravel 12 (PHP 8.2.27)
- **Database**: SQLite (`database/database.sqlite`) / MySQL compatible
- **Frontend / UI**: Blade Templating, Alpine.js for lightweight reactivity
- **Styling**: Tailwind CSS v4 with `@tailwindcss/vite`
- **Testing**: PHPUnit / Laravel Feature Testing Suite (100% test passing)

---

## 🚀 Quickstart & Local Installation Guide

### Prerequisites
- PHP 8.2 or higher (with `pdo_sqlite`, `mbstring`, `openssl`, `curl`, `gd` or `imagick` extensions enabled)
- Composer 2.x
- Node.js 20.x or higher & npm

### 1. Clone & Install Dependencies
```bash
git clone <repository_url> grambazar
cd grambazar

# Install PHP dependencies
composer install

# Install front-end dependencies
npm install
```

### 2. Environment Configuration
```bash
cp .env.example .env
php artisan key:generate
```

Ensure your `.env` contains:
```env
APP_NAME="GramBazar"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=sqlite

FILESYSTEM_DISK=public
STORE_CURRENCY_SYMBOL="₹"
STORE_CURRENCY_CODE="INR"
FREE_DELIVERY_THRESHOLD=499
DEFAULT_DELIVERY_FEE=40
MIN_ORDER_AMOUNT=150
```

### 3. Storage Symlink
```bash
php artisan storage:link
```

### 4. Database Migrations & Seeders
This executes all 16 database migrations and populates sample categories, 21 grocery items, vector illustrations, PIN codes, slots, coupons, and demo orders:
```bash
# Generate seed illustrations (if needed)
php artisan grambazar:seed-assets

# Run fresh migrations with seeders
php artisan migrate:fresh --seed
```

### 5. Build Front-End Assets
```bash
npm run build
```

### 6. Start the Development Server
```bash
php artisan serve
```
Visit the storefront at **`http://127.0.0.1:8000`** and the Admin panel at **`http://127.0.0.1:8000/admin`**.

---

## 🧪 Running Automated Tests

GramBazar includes a comprehensive test suite in `tests/Feature/GroceryPlatformTest.php` covering all functional requirements and business edge cases:

```bash
php artisan test
```

### Test Coverage Highlights:
- ✅ **Customer Authentication**: Registration, login session management, and logout.
- ✅ **Gram-to-Kilogram Calculation**: Tomatoes ₹40/kg base price evaluated as 250g = ₹10, 500g = ₹20, 1kg = ₹40.
- ✅ **Packaged Variant Pricing**: Fixed price for Rice 5kg Bag, Parle-G 1 vs 5 packets, Sunflower Oil 1L vs 2L bottles.
- ✅ **Cart Security & Integrity**: Prevents manipulated client-side price injections.
- ✅ **Overselling Prevention**: Unfulfillable or out-of-stock quantities rejected.
- ✅ **Coupon Engine**: Validates minimum order conditions, expiration dates, first-order criteria, and percentage caps.
- ✅ **Checkout & Atomic Stock Locking**: Subtotal, free delivery qualification, GST tax, and stock deduction inside atomic database transactions.
- ✅ **Order Lifecycle Transitions**: Strict transition rules (`pending` → `confirmed` → `packed` → `out_for_delivery` → `delivered`).
- ✅ **Cancellation Restock**: Auto-restocks cancelled inventory.
- ✅ **Customer Privacy**: 403 Forbidden protection preventing any customer from accessing another customer's orders or invoices.
- ✅ **Admin Role Protection**: Non-administrators blocked from accessing `/admin/*`.
- ✅ **Payment Security**: Failed payment attempts never create falsely paid records.

---

## 💳 Payment Gateway Integration (Razorpay)

GramBazar supports both **Cash on Delivery (COD)** and **Online Payments (UPI, Cards, NetBanking, Wallets)** via Razorpay.

### Configuration:
1. Sign up on [Razorpay Dashboard](https://dashboard.razorpay.com).
2. Generate API Keys in **Settings → API Keys** (Sandbox or Production).
3. Set your keys in the Admin Panel (**Admin → Store Settings → Payment Methods**) or in `.env`:
   ```env
   RAZORPAY_KEY_ID=rzp_test_...
   RAZORPAY_KEY_SECRET=your_key_secret
   RAZORPAY_WEBHOOK_SECRET=your_webhook_secret
   ```
4. Webhook URL:
   - Configure Razorpay webhook endpoint to: `https://yourdomain.com/payment/razorpay/webhook`
   - Select events: `order.paid`, `payment.failed`, `refund.processed`.
5. **Security**: Signature verification is computed using `hash_hmac('sha256', $orderId . '|' . $paymentId, $secret)`.

---

## 📦 Order Status Lifecycle & Fulfillment

Orders follow a validated status workflow:

```
[ pending ] ──► [ confirmed ] ──► [ processing / packed ] ──► [ out_for_delivery ] ──► [ delivered ]
     │                │
     └──► [ cancelled ] ◄──┘ (Stock is automatically restocked)
               │
          [ refund_pending ] ──► [ refunded ]
```

1. **Picking & Packing**: Warehouse staff print the **Packing Slip** (`/admin/orders/{id}/packing-slip`) with picking checkboxes and item details.
2. **Tax Invoices**: Store owners print customer tax invoices (`/admin/orders/{id}/invoice`) complete with GST breakdown and billing details.

---

## 🛡️ Production Deployment Guide

### Web Server (Nginx)
Recommended Nginx virtual host block:
```nginx
server {
    listen 80;
    listen [::]:80;
    server_name grambazar.yourdomain.com;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name grambazar.yourdomain.com;
    root /var/www/grambazar/public;

    ssl_certificate /etc/letsencrypt/live/grambazar.yourdomain.com/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/grambazar.yourdomain.com/privkey.pem;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
        fastcgi_hide_header X-Powered-By;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

### Optimize Caching & Configs
In production:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
npm run build
```

---

## 💾 Database Backup & Disaster Recovery

### 1. Manual Backup
```bash
# SQLite snapshot backup
cp database/database.sqlite database/backups/backup-$(date +%Y%m%d-%H%M).sqlite

# Media uploads backup
tar -czvf storage-backup-$(date +%Y%m%d).tar.gz storage/app/public/
```

### 2. Automated Daily Backup (Cron)
Add to your server crontab (`crontab -e`):
```bash
0 3 * * * cp /var/www/grambazar/database/database.sqlite /var/backups/grambazar/db-$(date +\%Y\%m\%d).sqlite
```

### 3. Restoration
To restore a snapshot:
```bash
cp /var/backups/grambazar/db-YYYYMMDD.sqlite /var/www/grambazar/database/database.sqlite
php artisan optimize:clear
```

---

## 📄 License
This application is open-sourced software licensed under the **MIT License**.
