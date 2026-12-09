# RANUSA — Platform Eksplorasi Potensi Daerah Indonesia

Dikembangkan untuk kompetisi **TECHCOMFEST 2026–2027**.

RANUSA (Ragam Nusantara) adalah aplikasi web full-stack berbasis Laravel 13 yang mempromosikan UMKM lokal, kuliner tradisional, destinasi wisata, ekonomi kreatif, dan Hidden Gems daerah Indonesia dengan pendekatan visual *Modern Indonesian Heritage*.

---

## Teknologi Utama

- **Backend**: PHP 8.4, Laravel 13 (`^13.0`), MySQL 8.4
- **Frontend**: Laravel Blade, Tailwind CSS v4, Vanilla JavaScript, Vite 7
- **Visualisasi & Interaksi**: GSAP, Swiper.js, Leaflet.js + OpenStreetMap, Chart.js, Lucide Icons, SweetAlert2
- **Pembayaran**: Midtrans Snap QRIS Sandbox (`midtrans/midtrans-php`) + Payment Simulation Mode terpisah

---

## Arsitektur Database (Mermaid ERD)

```mermaid
erDiagram
    users ||--o{ businesses : owns
    users ||--o{ submissions : submits
    users ||--o{ reviews : writes
    users ||--o{ bookmarks : saves
    users ||--o{ transactions : pays
    categories ||--o{ businesses : categorizes
    regions ||--o{ businesses : locates
    businesses ||--o{ business_photos : has
    businesses ||--o{ business_products : offers
    businesses ||--o{ business_operating_hours : schedules
    businesses ||--o{ reviews : receives
    businesses ||--o{ promotions : runs
    businesses ||--o{ business_views : tracks
    businesses ||--o{ business_clicks : tracks
    reviews ||--o| review_replies : has
    submissions ||--o{ submission_histories : logs
    promotion_packages ||--o{ transactions : prices
    transactions ||--o| promotions : activates
    transactions ||--o{ payment_notifications : receives
```

---

## Instalasi Lokal

1. Pastikan PHP (`^8.3`), Composer, Node.js, dan MySQL berjalan.
2. Salin konfigurasi environment jika belum ada:
   ```powershell
   copy .env.example .env
   ```
3. Instal dependency PHP dan JavaScript:
   ```powershell
   composer install
   npm install
   ```
4. Buat database MySQL `ranusa2026` dan `ranusa2026_test`, lalu sesuaikan kredensial di `.env`.
5. Jalankan key generator, migrasi, storage link, dan seeder:
   ```powershell
   php artisan key:generate
   php artisan migrate
   php artisan db:seed
   php artisan storage:link
   ```
6. Kompilasi asset frontend:
   ```powershell
   npm run build
   ```
7. Jalankan server pengembangan lokal:
   ```powershell
   php artisan serve
   ```

---

## Akun Demo Pengembangan Lokal

Seluruh akun demo menggunakan kata sandi `password` (khusus pengembangan lokal):

| Role | Email | Kata Sandi | Akses Utama |
| :--- | :--- | :--- | :--- |
| **Admin** | `ranusa202611@gmail.com` | `RANUSA_2026` | Kurasi & verifikasi bisnis, pengajuan, moderasi ulasan, laporan, paket promosi, pengaturan |
| **Owner** | `owner.ranusa@gmail.com` | `password` | Kelola UMKM, galeri foto (maks. 5 gratis), produk (maks. 10 gratis), balas ulasan, promosi QRIS, analitik |
| **User** | `user.ranusa@gmail.com` | `password` | Jelajah direktori, peta interaktif, bookmark, ulasan & rating, pengajuan potensi lokal |

---

## Konfigurasi Midtrans Sandbox & Payment Simulation

Tambahkan kredensial Midtrans Sandbox pada `.env` (jangan pernah menyimpan kunci produksi ke repository):

```env
MIDTRANS_CLIENT_KEY=your_sandbox_client_key
MIDTRANS_SERVER_KEY=your_sandbox_server_key
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_IS_SANITIZED=true
MIDTRANS_IS_3DS=true
```

- Endpoint Webhook Midtrans: `POST /webhooks/midtrans` (memvalidasi signature SHA-512, order ID, nominal `gross_amount`, dan menerapkan idempotency).
- **Payment Simulation Mode**: Tersedia di dashboard Owner pada menu **Promosi & QRIS** untuk demonstrasi kompetisi secara lokal tanpa transaksi uang asli dan tercatat terpisah dari transaksi Midtrans resmi.

---

## Perintah Pengembangan & Pengujian

```powershell
# Development Vite + Server
npm run dev
php artisan serve

# Build Produksi
npm run build

# Pengujian Otomatis (Feature & Unit Test)
php artisan test

# Cek Daftar Rute
php artisan route:list --except-vendor
```
