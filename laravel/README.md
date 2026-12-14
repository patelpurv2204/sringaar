# Sringaar — Saree Storefront & Shop Admin

A Laravel 12 e-commerce site for a handmade-saree atelier: a full storefront plus an
admin dashboard for the catalogue, site copy, payments and orders.

> **`laravel/` is the application.** The `.html`, `.css` and `.js` files that sit next
> to it are the original pre-Laravel static prototype, kept for reference only.

## Features

**Storefront**

- Home with hero slider, category tiles, featured picks and a preloader
- `/sarees` shop: category filter chips, price slider, sort, live result count
- Product detail pages with gallery, related products, quick view, cart and wishlist
- Collections, About, Contact (stored + validated), sitemap.xml, JSON-LD SEO
- Region-aware pricing: 8 shipping regions with their own currency, markup and
  delivery estimate, auto-detected from the browser locale and switchable in the header

**Accounts**

- Register / log in / log out, customer account page (profile + password)
- Admin-only area protected by an `admin` middleware

**Checkout**

- COD / UPI / Card: the order is recorded server-side and both the owner and the
  shopper are emailed a bill
- Razorpay: order created server-side, signature-verified capture, server-recalculated total
  (the client-sent amount is never trusted)

**Admin dashboard** (`/admin`)

- KPIs: pending orders, sales, products, live products, categories, slides, bands, low stock
- **Orders**: list with status filters, customer + address, purchased lines, payment method,
  and a status dropdown (pending → confirmed → shipped → delivered / cancelled)
- Products: CRUD, image upload, draft/live, featured & new-arrival flags, and a
  **Preview** button that renders the real product page from unsaved form data
- Categories, Hero Slides, Collection Bands
- Site Content editor (home/shop/about/contact copy + images)
- Pricing (uplift % and shipping) and Razorpay key settings

## Requirements

- PHP **8.2+** with `pdo_mysql`, `openssl`, `mbstring`, `fileinfo`, `curl`
- Composer 2
- MySQL 5.7+ / MariaDB (XAMPP's MySQL works)
- **No Node/npm needed** — all CSS and JS are plain files under `public/`

## Quick start

```bash
# 1. Create the database (any MySQL client)
mysql -u root -e "CREATE DATABASE sringaar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Point the app at it
cd laravel
cp .env.example .env          # then edit DB_DATABASE / DB_USERNAME / DB_PASSWORD

# 3. Install, key, migrate and seed the sample catalogue
composer setup

# 4. Run it
php artisan serve
```

Open **http://127.0.0.1:8000**.

`composer setup` runs `composer install`, creates `.env` if missing, generates the app key,
runs the migrations and seeds the demo catalogue.

> **Heads-up:** the seeders *replace* the catalogue (products, categories, hero slides,
> collection bands) with the sample data. Run `php artisan db:seed` once, on a fresh
> database — not again after you have added your own products.

## Admin login

| URL | Email | Password |
| --- | --- | --- |
| `/admin` | `admin@sringaar.in` | `password` |

Both come from `.env` (`ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`). Change the password
there and re-run `php artisan db:seed --class=AdminSeeder` to apply it.

## Running under XAMPP / Apache instead of `php artisan serve`

The web root must be **`laravel/public`**, not the project root. Either create a vhost with
`DocumentRoot ".../laravel/public"`, or drop a `.htaccess`/alias so requests reach
`laravel/public/index.php`. `public/.htaccess` already contains the standard Laravel
rewrite rules.

Running `php artisan serve` or `php -S 127.0.0.1:8000 -t public server.php` from `laravel/`
uses the bundled `server.php` router so `/css/...` and `/js/...` are served as real files.

## Tests

```bash
php artisan test      # or: composer test
```

**56 tests / 175 assertions** covering admin CRUD, product preview, order recording + emails,
Razorpay signature verification, access control, the storefront, the signed printable bill,
the bill link returned by the checkout APIs, the owner-notification recipient (dashboard
override + `.env` fallback) and the Notifications screen.

## Email: getting order alerts and customer bills delivered

Every placed order sends **two** emails:

| To | Message |
| --- | --- |
| Shop owner (`ADMIN_EMAIL`, default `patelpurv71@gmail.com`) | **New order** — customer, address, line items, amount, payment method + links to the dashboard and the bill |
| Customer (`customer_email`) | **Your Sringaar bill** — itemised invoice with totals, plus the link to the printable bill |

The app is pre-configured for Gmail over TLS on port 587 with a `failover` mailer:
if SMTP fails, the message is written to `storage/logs/laravel.log` instead of throwing,
so an order is **never** lost or blocked while mail is being set up.

> **Gmail requires an App Password.** A regular Gmail password is rejected with
> `534 5.7.9 Application-specific password required`, so orders will only reach the log
> until you do this once:
>
> 1. On your Google account, turn on **2-Step Verification** (required for App Passwords).
> 2. Open **Google Account → Security → 2-Step Verification → App passwords**
>    (or visit <https://myaccount.google.com/apppasswords>).
> 3. Create one named `sringaar-smtp` and copy the **16-character** password it shows.
> 4. Paste it into `laravel/.env` as `MAIL_PASSWORD=abcdefghijklmnop` and save.
> 5. Run `php artisan config:clear`, then go to **Admin → Notifications** and click
>    **Send a test email**.
>
> A success message means real mail is flowing; a failure shows the exact reason.

The recipient, shop name, GSTIN and bill footer note are editable in
**Admin → Notifications** — no `.env` edit needed to change who gets order alerts.

## Optional integrations

| Feature | Where to configure |
| --- | --- |
| Online payments | Admin → **Razorpay**, or `RAZORPAY_KEY_ID` / `RAZORPAY_SECRET` in `.env` |
| Owner notification address, bill GSTIN / footer | Admin → **Notifications** |
| Order emails | `MAIL_*` in `.env` (see the Email section above) |
| Canonical URLs / sitemap | `APP_URL` in `.env` |

If Razorpay keys are absent the store still works — the online-payment option simply
returns a clear "not configured" message and COD/UPI/Card remain available.

## Project layout

```
laravel/
├── app/
│   ├── Http/Controllers/       Storefront, auth, checkout, admin/*
│   ├── Http/Middleware/        EnsureUserIsAdmin
│   ├── Mail/                   OrderBill, NewOrderNotification
│   ├── Models/                 Product, Category, Order, HeroSlide, CollectionBand, Setting, User
│   └── Support/                ImageUploader
├── database/migrations/        Schema (products, orders, content tables, …)
├── database/seeders/           Sample catalogue, site copy, admin user
├── public/
│   ├── css/js                  Plain stylesheets and scripts (no build step)
│   ├── html/                   Legacy static pages served at /index.html, /sarees.html, …
│   └── index.php               Laravel front controller
├── resources/views/            Blade: storefront, auth, admin, emails
├── routes/web.php              All routes
├── server.php                  Router for PHP's built-in dev server
└── tests/                      Feature + unit tests
```

## Customer-facing routes

| Route | Page |
| --- | --- |
| `/` | Home (hero slider, categories, featured) |
| `/sarees` | Shop with filters, price slider and sort |
| `/collections` | Collection bands + new arrivals |
| `/product/{sku}` | Product detail |
| `/about`, `/contact` | Content pages (`POST /contact` stores an enquiry) |
| `/checkout` | Cart summary + shipping form |
| `/bill/{order}` | Printable bill — only via a **signed** URL (in the emails and the checkout confirmation) |
| `/login`, `/register`, `/account` | Customer accounts |
| `/api/products`, `/api/uplift` | JSON used by the storefront |
| `/api/orders`, `/api/razorpay/*` | Order placement + payment |
| `/sitemap.xml`, `/robots.txt` | SEO |
| `/admin/*` | Admin dashboard (admin users only) |
