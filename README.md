# 🏥 Aplikasi Antrian Rumah Sakit Mitra

Aplikasi web untuk manajemen antrian pasien dengan integrasi verifikasi BPJS (mock).

---

## 📋 Daftar Isi

-   [Persyaratan Sistem](#persyaratan-sistem)
-   [Instalasi](#instalasi)
-   [Menjalankan Aplikasi](#menjalankan-aplikasi)
-   [Data Demo](#data-demo)
-   [Fitur Utama](#fitur-utama)
-   [Troubleshooting](#troubleshooting)

---

## 📦 Persyaratan Sistem

### Untuk Mac:

-   **macOS** (10.14 atau lebih baru)
-   **Homebrew** (package manager)
-   **PHP** 8.1 atau lebih baru
-   **MySQL** 8.0 atau lebih baru
-   **Composer** (PHP package manager)
-   **Node.js & npm** (untuk frontend assets)

### Untuk Windows:

-   **Windows** 10 atau lebih baru
-   **PHP** 8.1 atau lebih baru
-   **MySQL** 8.0 atau lebih baru
-   **Composer**
-   **Node.js & npm**

### Untuk Linux:

-   **Ubuntu/Debian** 18.04 atau lebih baru
-   **PHP** 8.1 atau lebih baru
-   **MySQL** 8.0 atau lebih baru
-   **Composer**
-   **Node.js & npm**

---

## 🔧 Instalasi

### Step 1: Install Dependencies (Mac)

```bash
# Install Homebrew (jika belum ada)
/bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"

# Install PHP
brew install php

# Verifikasi PHP
php --version

# Install Composer
brew install composer

# Verifikasi Composer
composer --version

# Install MySQL
brew install mysql

# Start MySQL service
brew services start mysql

# Install Node.js & npm
brew install node

# Verifikasi Node & npm
node --version
npm --version
```

### Step 2: Clone atau Download Project

```bash
# Pilih satu dari opsi berikut:

# Opsi 1: Clone dari Git
git clone <URL_REPOSITORY> hospital-queue
cd hospital-queue

# Opsi 2: Extract dari ZIP
unzip hospital-queue.zip
cd hospital-queue
```

### Step 3: Install PHP Dependencies

```bash
# Install semua package PHP yang diperlukan
composer install
```

Output yang diharapkan:

```
Loading composer repositories...
Installing dependencies...
✓ Package installed successfully
```

### Step 4: Setup Environment File

```bash
# Copy file environment
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Step 5: Configure Database

Edit file `.env`:

```bash
# Menggunakan text editor (VS Code recommended)
nano .env

# Atau bisa dibuka dengan editor pilihan Anda
```

Cari bagian database dan ubah seperti ini:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=hospital_queue
DB_USERNAME=root
DB_PASSWORD=
```

**Penjelasan:**

-   `DB_HOST`: Alamat server database (gunakan 127.0.0.1 untuk local)
-   `DB_PORT`: Port default MySQL (3306)
-   `DB_DATABASE`: Nama database (buat baru)
-   `DB_USERNAME`: Username MySQL (default: root)
-   `DB_PASSWORD`: Password MySQL (kosong jika tidak ada)

### Step 6: Create Database

```bash
# Login ke MySQL
mysql -u root

# Di prompt MySQL, ketik:
CREATE DATABASE hospital_queue;
EXIT;

# Atau langsung dari terminal:
mysql -u root -e "CREATE DATABASE hospital_queue;"
```

### Step 7: Run Migrations & Seeders

```bash
# Jalankan migrations (membuat tabel)
php artisan migrate

# Output yang diharapkan:
# Migration table created successfully
# Migrating: 0001_01_01_000000_create_users_table
# Migrated: 0001_01_01_000000_create_users_table (123ms)
# ... (untuk semua tables)

# Populate sample data
php artisan db:seed

# Output yang diharapkan:
# Seeding: Database\Seeders\BpjsPesertaSeeder
# Seeded: Database\Seeders\BpjsPesertaSeeder (21ms)
# Seeding: Database\Seeders\DepartmentSeeder
# Seeded: Database\Seeders\DepartmentSeeder (45ms)
# Seeding: Database\Seeders\DoctorSeeder
# Seeded: Database\Seeders\DoctorSeeder (78ms)
```

### Step 8: Install Frontend Dependencies (Optional)

```bash
# Install npm packages
npm install

# Compile assets (jika ada Tailwind/CSS yang perlu di-compile)
npm run dev
```

---

## 🚀 Menjalankan Aplikasi

### Start Development Server

```bash
# Terminal 1: Start Laravel development server
php artisan serve

# Output yang diharapkan:
#    INFO  Server running on [http://127.0.0.1:8000]
#    Press Ctrl+C to stop the server.
```

### Akses Aplikasi

Buka browser dan pergi ke:

```
http://localhost:8000
```

Atau jika ingin akses dari device lain (smartphone):

```
http://YOUR_COMPUTER_IP:8000
```

Cari IP komputer Anda:

```bash
# Mac/Linux
ifconfig | grep "inet "

# Windows
ipconfig | grep IPv4
```

---

## 📊 Data Demo

### Data BPJS Peserta (untuk testing)

Gunakan salah satu NIK berikut untuk registrasi:

| No. | NIK              | Nama           | No. Kartu     | Status      |
| --- | ---------------- | -------------- | ------------- | ----------- |
| 1   | 3173020812900001 | Budi Santoso   | 0000123456789 | Aktif       |
| 2   | 3173021501850002 | Siti Nurhaliza | 0000987654321 | Aktif       |
| 3   | 3173022202880003 | Ahmad Ridho    | 0000111222333 | Tidak Aktif |
| 4   | 3173023103900004 | Rina Wijaya    | 0000444555666 | Aktif       |
| 5   | 3173024404920005 | Hendra Kusuma  | 0000777888999 | Aktif       |

### Contoh User untuk Testing

```
Nama Lengkap: Budi Santoso
Email: budi@example.com
No. Telepon: 08123456789
NIK: 3173020812900001
Tanggal Lahir: 1990-12-08
Alamat: Jalan Merdeka No. 1, Bekasi
No. BPJS: 0000123456789
Password: password123
```

---

## ✨ Fitur Utama

### 1. Registrasi & Verifikasi BPJS

-   Form registrasi lengkap dengan validasi
-   Verifikasi NIK ke data BPJS (mock)
-   Auto-fill data pasien dari database BPJS

### 2. Manajemen Antrian

-   Buat antrian baru dengan pilihan departemen
-   Pilih dokter spesialis
-   Isi keluhan/keperluan pemeriksaan
-   Tentukan tipe kunjungan (reguler/urgent)

### 3. Tracking Antrian Real-time

-   Lihat nomor antrian & estimasi waktu tunggu
-   Posisi antrian update setiap 5 detik
-   Status antrian (menunggu/dilayani/selesai)

### 4. Edit Antrian

-   Ubah dokter yang dipilih
-   Ubah keluhan
-   Ubah tipe kunjungan
-   Hanya bisa edit jika status masih "menunggu"

### 5. Dashboard Interaktif

-   Statistik kunjungan (total, kehadiran, tidak datang)
-   Riwayat kunjungan scrollable
-   Notifikasi terbaru
-   Animasi & efek visual yang menarik

### 6. Responsive Design

-   Mobile-friendly dengan hamburger menu
-   Optimal di semua ukuran layar
-   Touch-friendly buttons & inputs

---

## 🧪 Testing Aplikasi

### Test Flow Lengkap:

#### 1. Register Akun Baru

```
1. Buka http://localhost:8000/register
2. Isi form dengan data:
   - Nama: Budi Santoso
   - Email: budi@example.com
   - No. Telp: 08123456789
   - NIK: 3173020812900001
   - Tgl Lahir: 1990-12-08
   - Alamat: Jalan Merdeka
   - No. BPJS: 0000123456789
   - Password: password123
3. Click "Daftar Akun"
```

#### 2. Lihat Dashboard

```
1. Akan otomatis redirect ke dashboard
2. Lihat greeting message
3. Lihat data BPJS terverifikasi (status, kelas, faskes)
```

#### 3. Buat Antrian

```
1. Click "Buat Antrian Baru"
2. Pilih departemen (misal: Poli Umum)
3. Pilih dokter dari dropdown
4. Isi keluhan (minimal 10 karakter)
5. Pilih tipe kunjungan
6. Click "Buat Antrian"
```

#### 4. Lihat Detail Antrian

```
1. Akan melihat nomor antrian besar
2. Lihat status & informasi detail
3. Lihat auto-refresh setiap 5 detik
```

#### 5. Edit Antrian

```
1. Click "Edit Antrian" dari dashboard
2. Ubah dokter, keluhan, atau tipe
3. Click "Simpan Perubahan"
```

#### 6. Batalkan Antrian

```
1. Click "Batalkan Antrian"
2. Confirm dengan click OK
3. Antrian akan dihapus dan kembali ke dashboard
```

#### 7. Logout

```
1. Click "Logout" di navigation bar
2. Akan redirect ke halaman login
```

---

## 🔧 Troubleshooting

### Error 1: "SQLSTATE[HY000] [2002] No such file or directory"

**Penyebab:** Koneksi database gagal (MySQL tidak running)

**Solusi:**

```bash
# Check status MySQL
brew services list

# Jika MySQL tidak running, start
brew services start mysql

# Atau gunakan command:
mysql.server start

# Cek koneksi
mysql -u root
```

---

### Error 2: "Class not found"

**Penyebab:** Autoload cache tidak updated

**Solusi:**

```bash
# Regenerate autoload
composer dump-autoload

# Clear cache
php artisan cache:clear
php artisan config:clear

# Restart server
php artisan serve
```

---

### Error 3: "SQLSTATE[42S02]: Table or view not found"

**Penyebab:** Migrations belum dijalankan

**Solusi:**

```bash
# Jalankan migrations
php artisan migrate

# Jika masih error, reset database
php artisan migrate:fresh --seed
```

---

### Error 4: "No application encryption key has been generated"

**Penyebab:** APP_KEY belum diset di .env

**Solusi:**

```bash
# Generate key
php artisan key:generate

# Cek .env apakah APP_KEY sudah ada
cat .env | grep APP_KEY
```

---

### Error 5: "419 Page Expired / CSRF token mismatch"

**Penyebab:** Session cache kadaluarsa

**Solusi:**

```bash
# Clear cache
php artisan cache:clear

# Clear view cache
php artisan view:clear

# Buka browser incognito/private mode untuk fresh session
```

---

### Error 6: "Port 8000 already in use"

**Penyebab:** Port 8000 sudah digunakan aplikasi lain

**Solusi:**

```bash
# Gunakan port berbeda
php artisan serve --port=8001

# Atau gunakan port random
php artisan serve --host=0.0.0.0 --port=8080

# Atau kill process yang menggunakan port 8000
# Mac/Linux:
lsof -ti:8000 | xargs kill -9

# Windows:
netstat -ano | findstr :8000
taskkill /PID <PID> /F
```

---

## 📝 Perintah Berguna

```bash
# Database
php artisan migrate                    # Jalankan migrations
php artisan migrate:fresh --seed       # Reset & seed database
php artisan db:seed                    # Seed database saja
php artisan tinker                     # Akses database interaktif

# Cache
php artisan cache:clear                # Clear cache
php artisan config:clear               # Clear config cache
php artisan view:clear                 # Clear view cache

# Development
php artisan serve                      # Start dev server
php artisan serve --port=8001          # Start di port berbeda
php artisan make:model NamaModel       # Buat model baru
php artisan make:controller NamaController  # Buat controller
php artisan make:migration table_name  # Buat migration

# Production
php artisan config:cache               # Cache config
php artisan route:cache                # Cache routes
php artisan optimize                   # Optimize application
```

---

## 📚 Struktur Folder Penting

```
hospital-queue/
├── app/
│   ├── Http/
│   │   └── Controllers/        # Controller aplikasi
│   ├── Models/                 # Model database
│   └── Services/               # Business logic services
├── database/
│   ├── migrations/             # File migrations (table creator)
│   └── seeders/                # File seeders (sample data)
├── resources/
│   ├── views/                  # Blade template HTML
│   │   ├── components/         # Reusable components
│   │   ├── layouts/            # Base layouts
│   │   ├── auth/               # Auth pages
│   │   └── queue/              # Queue pages
│   ├── css/                    # CSS files
│   └── js/                     # JavaScript files
├── routes/
│   ├── web.php                 # Route aplikasi
│   └── api.php                 # Route API (jika ada)
├── .env                        # Environment variables
├── .env.example                # Template environment
├── composer.json               # PHP dependencies
├── package.json                # Node dependencies
└── README.md                   # Dokumentasi ini
```

---

## 🔐 Security Tips

### Untuk Production:

1. **Change APP_KEY**

    ```bash
    php artisan key:generate
    ```

2. **Set Strong Database Password**

    ```
    DB_PASSWORD=YourStrongPassword123!
    ```

3. **Enable HTTPS**

    - Gunakan SSL certificate
    - Set `APP_URL=https://yourdomain.com`

4. **Set APP_DEBUG=false**

    ```
    APP_DEBUG=false
    ```

5. **Change Default Admin Credentials**
    - Update password default users

---

## 📞 Support

Jika ada pertanyaan atau error:

1. **Cek error message** di terminal / browser console
2. **Jalankan command troubleshooting** di atas
3. **Cek file `.env`** - apakah konfigurasi sudah benar?
4. **Check MySQL** - apakah service running?
5. **Cek PHP version** - `php --version` (harus 8.1+)

---

## 📄 Lisensi

Aplikasi ini dibuat untuk keperluan internship.

---

## ✅ Checklist Instalasi

Pastikan semua sudah selesai:

-   [ ] Homebrew/Package manager terinstall
-   [ ] PHP 8.1+ terinstall
-   [ ] MySQL 8.0+ terinstall & running
-   [ ] Composer terinstall
-   [ ] Node.js & npm terinstall
-   [ ] Project sudah di-clone/extract
-   [ ] `composer install` sudah dijalankan
-   [ ] `.env` sudah dikonfigurasi
-   [ ] Database sudah dibuat
-   [ ] Migrations sudah dijalankan (`php artisan migrate`)
-   [ ] Seeders sudah dijalankan (`php artisan db:seed`)
-   [ ] Server sudah running (`php artisan serve`)
-   [ ] Aplikasi bisa dibuka di `http://localhost:8000`

---

**Semoga lancar dalam pengembangan aplikasi antrian rumah sakit! 🚀**

Terakhir update: 17 November 2025
Versi aplikasi: 1.0.0
