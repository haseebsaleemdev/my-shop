# Free Online Deployment: Render + Aiven MySQL

Deploy `my-shop` online for free in ~5 minutes using **Aiven (Free MySQL)** and **Render (Free Web Service)**.

## Step 1: Create a Free MySQL Database on Aiven
1. Sign up at https://console.aiven.io (no credit card required for the Free tier).
2. Click **Create Service** → choose **MySQL** → select the **Free** plan and a nearby region (e.g. DigitalOcean Bangalore / Singapore / AWS Frankfurt).
3. Once status is **Running**, open the service Overview and copy:
   - **Host** (e.g. `mysql-xxxx.aivencloud.com`)
   - **Port** (e.g. `24123`)
   - **Database Name** (`defaultdb`)
   - **User** (`avnadmin`)
   - **Password**

## Step 2: Deploy `my-shop` on Render
1. Go to https://dashboard.render.com and sign in with GitHub.
2. Click **New +** → **Web Service** (or **Blueprint** to auto-read `render.yaml`) and select your repo: **`haseebsaleemdev/my-shop`**.
3. Settings:
   - **Runtime:** `Docker`
   - **Instance Type:** `Free`
4. Add these **Environment Variables** in Render:
   | Key | Value |
   | --- | --- |
   | `APP_NAME` | `Stlyex` |
   | `APP_ENV` | `production` |
   | `APP_DEBUG` | `false` |
   | `APP_KEY` | `base64:vfQhcDHKyoWcTMK/jsOPySAFR6sFnQg/4EPojxikXtY=` *(or run `php artisan key:generate --show`)* |
   | `APP_URL` | `https://your-service-name.onrender.com` |
   | `LOG_CHANNEL` | `stderr` |
   | `SESSION_DRIVER` | `database` |
   | `CACHE_STORE` | `database` |
   | `QUEUE_CONNECTION` | `sync` |
   | `DB_CONNECTION` | `mysql` |
   | `DB_HOST` | *(Aiven Host)* |
   | `DB_PORT` | *(Aiven Port)* |
   | `DB_DATABASE` | `defaultdb` |
   | `DB_USERNAME` | `avnadmin` |
   | `DB_PASSWORD` | *(Aiven Password)* |
   | `DB_SSL_VERIFY` | `false` |
   | `MYSQL_ATTR_SSL_CA` | `/etc/ssl/certs/ca-certificates.crt` |
5. Click **Create Web Service**.

## What Happens Automatically on First Boot
- Render builds the Docker container (`php:8.5-apache`).
- `docker/render-start.sh` automatically runs `php artisan migrate --force` and seeds your store with PKR products, coupons (`WELCOME10`, `PAK20`, `FLAT500`), sample orders, and the admin account (`admin@myshop.test` / `password`) on first boot.
- Your store is live at `https://your-service-name.onrender.com` and Admin Panel at `https://your-service-name.onrender.com/admin`!
