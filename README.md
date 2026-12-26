# LUNA SHOP (`my-shop`) — Lightweight Laravel + Livewire E-Commerce

A fast, mobile-first & WebView-ready e-commerce store built with **Laravel + Blade + Livewire**, designed to run smoothly on lightweight **cPanel / shared PHP + MySQL hosting** (no Node.js, no Redis, no queue workers required).

## Key Features
- **Luna-Inspired Mobile & WebView UI**: Editorial warm-ivory aesthetic, horizontal scrollable category pills, bottom mobile app navigation bar, zero heavy JS/CSS frameworks for sub-second mobile load times.
- **100% Dynamic Storefront**: Brand name, currency (`Rs.` / `PKR`), announcement bar, hero banner, flash sale countdown, free shipping threshold, and delivery fee are all editable from **Admin → Store Settings**.
- **Discounts, Flash Sales & Promo Coupons**: Per-product sale prices with automatic `% OFF` badges, countdown timer, 1-click Bulk Flash Sale manager by category, and coupon codes (`WELCOME10`, `PAK20`, `FLAT500`).
- **Fast 1-Step Short Checkout**: Express guest checkout with Full Name, Mobile/WhatsApp, Pakistan City selector, Address, and Payment Method (Cash on Delivery, EasyPaisa, JazzCash, Bank Transfer).
- **Admin Dashboard (`/admin`)**: KPI overview, order pipeline, order management with status/payment updates & printable invoices, products CRUD (direct `public/uploads/products` upload — no symlink needed on cPanel), categories, coupons, and settings.

## Local Docker URLs
- **Storefront**: `http://localhost:8001`
- **Admin Panel**: `http://localhost:8001/admin`
- **Demo Admin Login**: `admin@myshop.test` / `password`
- **Demo Customer Login**: `customer@myshop.test` / `password`

See [CPANEL_DEPLOY.md](CPANEL_DEPLOY.md) for deploying to shared cPanel PHP + MySQL hosting.
