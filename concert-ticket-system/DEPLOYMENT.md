# Concert Ticket System - CapRover Deployment Guide

## Prerequisites

1. CapRover server sudah terinstall dan berjalan
2. Database MySQL sudah tersedia (bisa menggunakan One-Click App di CapRover)
3. Git repository untuk source code

## Langkah-langkah Deployment

### 1. Setup Database MySQL di CapRover

1. Login ke CapRover Dashboard
2. Pergi ke **Apps** → **One-Click Apps/Databases**
3. Cari dan install **MySQL**
4. Catat nama app MySQL (contoh: `mysql-db`)
5. Set password root MySQL

### 2. Buat App Baru di CapRover

1. Pergi ke **Apps** → **Create A New App**
2. Masukkan nama app (contoh: `concert-ticket`)
3. Klik **Create New App**

### 3. Konfigurasi Environment Variables

Di halaman app, pergi ke **App Configs** dan tambahkan environment variables berikut:

```
APP_NAME=Concert Ticket System
APP_ENV=production
APP_KEY=base64:GENERATE_YOUR_KEY_HERE
APP_DEBUG=false
APP_URL=https://concert-ticket.your-domain.com

LOG_CHANNEL=stack
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=srv-captain--mysql-db
DB_PORT=3306
DB_DATABASE=concert_ticket
DB_USERNAME=root
DB_PASSWORD=your_mysql_password

CACHE_DRIVER=file
SESSION_DRIVER=file
QUEUE_CONNECTION=sync

RUN_MIGRATIONS=true
RUN_SEEDERS=false
```

> **Note:** 
> - Ganti `mysql-db` dengan nama app MySQL Anda
> - Generate APP_KEY dengan: `php artisan key:generate --show`
> - Format DB_HOST: `srv-captain--{nama-app-mysql}`

### 4. Enable HTTPS

1. Di halaman app, pergi ke **HTTP Settings**
2. Enable **HTTPS**
3. Klik **Enable HTTPS**

### 5. Deploy Aplikasi

#### Option A: Deploy via Git (Recommended)

1. Di halaman app, pergi ke **Deployment**
2. Pilih **Method 3: Deploy from Github/Gitlab/Bitbucket**
3. Masukkan URL repository
4. Set branch (contoh: `main`)
5. Klik **Save & Update**

#### Option B: Deploy via Tarball Upload

1. Di terminal lokal, buat tarball:
```bash
cd concert-ticket-system
tar -cvf deploy.tar --exclude='node_modules' --exclude='.git' --exclude='vendor' .
```
2. Upload file `deploy.tar` via CapRover Dashboard

#### Option C: Deploy via CapRover CLI

1. Install CapRover CLI:
```bash
npm install -g caprover
```

2. Login ke CapRover:
```bash
caprover login
```

3. Deploy:
```bash
cd concert-ticket-system
caprover deploy
```

### 6. Buat Database

Setelah MySQL app berjalan:

1. Akses MySQL container:
```bash
docker exec -it $(docker ps -qf "name=srv-captain--mysql-db") mysql -u root -p
```

2. Buat database:
```sql
CREATE DATABASE concert_ticket;
```

### 7. Jalankan Migrations (Otomatis)

Migrations akan berjalan otomatis saat deployment jika `RUN_MIGRATIONS=true`.

Untuk menjalankan manual:
1. Masuk ke container:
```bash
docker exec -it $(docker ps -qf "name=srv-captain--concert-ticket") sh
```

2. Jalankan migration:
```bash
php artisan migrate --force
```

### 8. Jalankan Seeders (Optional)

Set `RUN_SEEDERS=true` di environment variables, atau jalankan manual:
```bash
docker exec -it $(docker ps -qf "name=srv-captain--concert-ticket") php artisan db:seed --force
```

## Troubleshooting

### Melihat Logs
```bash
docker logs $(docker ps -qf "name=srv-captain--concert-ticket") --tail 100
```

### Clear Cache
```bash
docker exec -it $(docker ps -qf "name=srv-captain--concert-ticket") sh
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

### Permission Issues
```bash
docker exec -it $(docker ps -qf "name=srv-captain--concert-ticket") sh
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache
```

## File Structure untuk Deployment

```
concert-ticket-system/
├── captain-definition      # CapRover config
├── Dockerfile              # Docker build instructions
├── .dockerignore           # Files to exclude from build
├── docker/
│   ├── nginx.conf          # Nginx configuration
│   ├── supervisord.conf    # Process manager config
│   ├── php.ini             # PHP configuration
│   └── start.sh            # Startup script
└── ... (Laravel files)
```

## Tips Production

1. **Generate APP_KEY baru untuk production:**
   ```bash
   php artisan key:generate --show
   ```
   Copy output dan set di environment variables

2. **Optimize untuk production:**
   Sudah dihandle otomatis di `start.sh`:
   - `php artisan config:cache`
   - `php artisan route:cache`
   - `php artisan view:cache`

3. **Monitor Resources:**
   - Set memory limit sesuai kebutuhan
   - Monitor penggunaan disk untuk logs

4. **Backup Database:**
   Setup backup reguler untuk database MySQL
