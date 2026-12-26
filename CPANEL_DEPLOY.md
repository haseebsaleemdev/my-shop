# Deploying `my-shop` to Shared cPanel Hosting (PHP + MySQL Only)

This application is pre-configured for lightweight cPanel / WordPress-style shared hosting:
- **Zero Node.js required** (self-contained CSS in `public/css/` + Livewire built-in assets)
- **Zero Redis / Supervisor required** (`SESSION_DRIVER=database`, `CACHE_STORE=database`, `QUEUE_CONNECTION=sync`)
- **Zero `storage:link` required** (product images upload directly to `public/uploads/products`)

## Step-by-Step Deployment

1. **Create a MySQL Database in cPanel**
   - Go to **cPanel → MySQL Databases**, create a database and user, and grant **All Privileges**.

2. **Upload Files**
   - Zip the `my-shop` folder (including `vendor/` if your cPanel doesn't have SSH/Composer).
   - Upload and extract into your domain folder (e.g. `~/my-shop` or `public_html`).
   - **Recommended**: Point your domain's Document Root to `.../my-shop/public`.
   - **Alternative (if you must use `public_html` directly)**: Put the project in `public_html` and add this `.htaccess` in `public_html/.htaccess`:
     ```apache
     <IfModule mod_rewrite.c>
         RewriteEngine On
         RewriteRule ^(.*)$ public/$1 [L]
     </IfModule>
     ```

3. **Configure `.env`**
   - Copy `.env.example` to `.env` and update:
     ```env
     APP_NAME="LUNA SHOP"
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://yourdomain.com

     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=your_cpanel_db
     DB_USERNAME=your_cpanel_user
     DB_PASSWORD=your_cpanel_password

     SESSION_DRIVER=database
     CACHE_STORE=database
     QUEUE_CONNECTION=sync
     ```

4. **Set Folder Permissions**
   - Ensure `storage/`, `bootstrap/cache/`, and `public/uploads/` are writable (`755` or `775`).

5. **Run Migrations & Seeder**
   - Via cPanel Terminal (or export/import SQL from local phpMyAdmin/MySQL):
     ```bash
     php artisan key:generate --force
     php artisan migrate --seed --force
     php artisan config:cache
     php artisan route:cache
     php artisan view:cache
     ```

6. **Change Default Admin Password**
   - Sign in at `https://yourdomain.com/login` with `admin@myshop.test` / `password` and update credentials for production.
