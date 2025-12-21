# Aplikasi Presensi - Kitpeyut University

Aplikasi presensi berbasis QR Code untuk dosen dan mahasiswa menggunakan Laravel 12 dengan Bootstrap.

## 📋 Fitur Utama

### Autentikasi
- Login untuk dosen dan mahasiswa
- Redirect otomatis berdasarkan role

### Dashboard Dosen
- Statistik mata kuliah dan mahasiswa terdaftar
- Lihat jadwal perkuliahan hari ini
- Generate QR Code untuk presensi
- Kelola persetujuan enrollment mahasiswa
- Input presensi batch untuk seluruh kelas

### Dashboard Mahasiswa
- Ringkasan persentase kehadiran
- Jadwal perkuliahan hari ini
- Scan QR Code untuk presensi otomatis
- Pengajuan izin/sakit
- Request enrollment mata kuliah baru
- Edit profil (telepon, foto)

### Fitur Tambahan
- **Analytics**: Grafik dan statistik kehadiran
- **Laporan**: Generate laporan PDF per mata kuliah
- **Notifikasi**: Real-time notification untuk approval/rejection
- **QR Session**: Presensi via QR Code dengan validasi waktu

---

## 🔄 Alur Aplikasi (Flow)

```
┌─────────────────────────────────────────────────────────────────┐
│                         LOGIN                                    │
│                    /login (AuthController)                       │
└─────────────────────┬───────────────────────────────────────────┘
                      │
        ┌─────────────┴─────────────┐
        ▼                           ▼
┌───────────────┐           ┌───────────────┐
│    DOSEN      │           │   MAHASISWA   │
│  /dosen/*     │           │  /mahasiswa/* │
└───────┬───────┘           └───────┬───────┘
        │                           │
        ▼                           ▼
┌───────────────────────────────────────────────────────────────┐
│                      DASHBOARD                                 │
├───────────────────────────────────────────────────────────────┤
│  DOSEN:                        │  MAHASISWA:                  │
│  - Lihat statistik             │  - Lihat % kehadiran         │
│  - Jadwal hari ini             │  - Jadwal hari ini           │
│  - Kelola mata kuliah          │  - Lihat riwayat presensi    │
└───────────────────────────────────────────────────────────────┘
        │                           │
        ▼                           ▼
┌───────────────┐           ┌───────────────┐
│  PRESENSI     │           │  SCAN QR      │
│  /presences   │◄─────────►│  /scan        │
│  (Batch/QR)   │   QR Code │  (Html5Qrcode)│
└───────────────┘           └───────────────┘
        │                           │
        ▼                           ▼
┌───────────────────────────────────────────────────────────────┐
│                    ENROLLMENT SYSTEM                           │
├───────────────────────────────────────────────────────────────┤
│  1. Mahasiswa request enrollment → /mahasiswa/enrollments     │
│  2. Dosen approve/reject → /dosen/enrollments                 │
│  3. Notifikasi dikirim ke kedua pihak                         │
└───────────────────────────────────────────────────────────────┘
        │                           │
        ▼                           ▼
┌───────────────────────────────────────────────────────────────┐
│                      IZIN / SAKIT                              │
├───────────────────────────────────────────────────────────────┤
│  1. Mahasiswa ajukan izin → /mahasiswa/izin                   │
│  2. Dosen approve/reject → /dosen/izin                        │
│  3. Status tercatat di presensi                               │
└───────────────────────────────────────────────────────────────┘
        │                           │
        ▼                           ▼
┌───────────────────────────────────────────────────────────────┐
│                  LAPORAN & ANALYTICS                           │
├───────────────────────────────────────────────────────────────┤
│  - Dosen: Generate PDF per matkul → /dosen/reports            │
│  - Mahasiswa: Lihat rekap pribadi → /mahasiswa/reports        │
│  - Analytics: Grafik kehadiran → /analytics                   │
└───────────────────────────────────────────────────────────────┘
```

---

## 🗂️ Struktur Route

| Route | Controller | Deskripsi |
|-------|------------|-----------|
| `GET /login` | AuthController | Halaman login |
| `GET /dashboard` | - | Redirect ke dashboard sesuai role |
| `GET /dosen/dashboard` | DosenDashboardController | Dashboard dosen |
| `GET /dosen/qr-code` | DosenDashboardController | Generate QR presensi |
| `GET /dosen/enrollments` | DosenDashboardController | Kelola enrollment |
| `GET /dosen/izin` | DosenIzinController | Kelola izin mahasiswa |
| `GET /dosen/reports` | ReportController | Generate laporan |
| `GET /dosen/schedule` | DosenScheduleController | Kelola jadwal |
| `GET /mahasiswa/dashboard` | MahasiswaDashboardController | Dashboard mahasiswa |
| `GET /mahasiswa/scan` | ScanController | Scan QR presensi |
| `GET /mahasiswa/enrollments` | MahasiswaDashboardController | Request enrollment |
| `GET /mahasiswa/izin` | MahasiswaIzinController | Ajukan izin |
| `GET /mahasiswa/profile` | MahasiswaDashboardController | Edit profil |
| `GET /analytics` | AnalyticsController | Grafik analytics |
| `GET /notifications` | NotificationController | Pusat notifikasi |

---

## 🗄️ Struktur Database

```
users
├── id, name, email, password, role (dosen/mahasiswa)

mahasiswas
├── id, user_id, nim, jurusan, angkatan, phone, photo

matkuls
├── id, kode, nama, dosen_id, semester, credits, hari, jam

enrollments
├── id, mahasiswa_id, matkul_id, status (pending/approved/rejected)

presences
├── id, matkul_id, mahasiswa_id, tanggal, status, note, locked

izins
├── id, mahasiswa_id, matkul_id, tanggal, jenis (izin/sakit), keterangan, status

qr_sessions
├── id, matkul_id, token, expires_at

notifications
├── id, type, notifiable_type, notifiable_id, data, read_at
```

---

## 🚀 Instalasi

### Requirements
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd tubes-webpro

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi
DB_USERNAME=root
DB_PASSWORD=

# 5. Jalankan migrations dan seeders
php artisan migrate --seed

# 6. Build assets
npm run build        # Production
# atau
npm run dev          # Development (hot reload)

# 7. Jalankan server
php artisan serve
```

Aplikasi tersedia di `http://localhost:8000`

---

## 👤 Akun Demo

### Dosen
- **Email:** `dosen@example.com`
- **Password:** `password123`

### Mahasiswa
- **Email:** `mahasiswa@example.com` s/d `mahasiswa10@example.com`
- **Password:** `password123`

---

## 🛠️ Teknologi

- **Backend:** Laravel 12
- **Frontend:** Bootstrap 5, Font Awesome
- **Database:** MySQL
- **Charts:** Chart.js
- **QR Code:** Html5-QrCode
- **PDF:** DomPDF

---

## 📁 Struktur Folder

```
tubes-webpro/
├── app/
│   ├── Http/Controllers/
│   │   ├── Dosen/          # Controller khusus dosen
│   │   ├── Mahasiswa/      # Controller khusus mahasiswa
│   │   ├── AuthController.php
│   │   ├── AnalyticsController.php
│   │   ├── NotificationController.php
│   │   ├── PresenceController.php
│   │   └── ReportController.php
│   ├── Models/             # Eloquent models
│   └── Notifications/      # Notification classes
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/            # Database seeders
├── resources/views/
│   ├── auth/               # Login view
│   ├── dosen/              # Views khusus dosen
│   ├── mahasiswa/          # Views khusus mahasiswa
│   ├── analytics/          # Analytics views
│   ├── reports/            # Report views
│   └── layouts/            # Layout utama
├── routes/
│   └── web.php             # Route definitions
└── public/
    └── vendor/html5-qrcode/ # QR scanner library
```

---

## 📄 License

MIT
