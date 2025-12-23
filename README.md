# 🎓 Aplikasi Presensi - KITPEYUT University

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
  <img src="https://img.shields.io/badge/Bootstrap-5-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white" alt="Bootstrap">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
  <img src="https://img.shields.io/badge/MySQL-8.0-4479A1?style=for-the-badge&logo=mysql&logoColor=white" alt="MySQL">
</p>

<p align="center">
  Sistem Presensi Digital berbasis QR Code untuk Dosen dan Mahasiswa
</p>

---

## 📖 Daftar Isi

- [Fitur Utama](#-fitur-utama)
- [Screenshots](#-screenshots)
- [Alur Aplikasi](#-alur-aplikasi-flow)
- [Dokumentasi API](#-dokumentasi-api)
- [Instalasi](#-instalasi)
- [Akun Demo](#-akun-demo)
- [Teknologi](#️-teknologi)
- [Struktur Folder](#-struktur-folder)
- [License](#-license)

---

## ✨ Fitur Utama

### 🔐 Autentikasi
- Login untuk dosen dan mahasiswa dengan role-based access
- Remember me functionality
- Forgot password dengan email reset
- Redirect otomatis berdasarkan role

### 👨‍🏫 Dashboard Dosen
- Statistik mata kuliah dan mahasiswa terdaftar
- Lihat jadwal perkuliahan hari ini
- Generate QR Code untuk presensi (berlaku 15 menit)
- Kelola persetujuan enrollment mahasiswa
- Input presensi batch untuk seluruh kelas
- Validasi izin mahasiswa (approve/reject)
- Generate laporan PDF per mata kuliah

### 👨‍🎓 Dashboard Mahasiswa
- Ringkasan persentase kehadiran per mata kuliah
- Jadwal perkuliahan hari ini
- Scan QR Code untuk presensi otomatis
- Pengajuan izin/sakit dengan upload bukti
- Request enrollment mata kuliah baru
- Edit profil (telepon, foto)
- Lihat riwayat presensi

### 📱 Mobile Responsive
- Tampilan responsif untuk smartphone dan tablet
- Bottom navigation untuk akses cepat
- Hamburger menu dengan slide-in drawer
- Tab-based login untuk mobile
- Touch-friendly UI elements

### 🔔 Fitur Tambahan
- **Analytics**: Grafik dan statistik kehadiran real-time
- **Laporan**: Generate laporan PDF per mata kuliah
- **Notifikasi**: Real-time notification untuk approval/rejection
- **QR Session**: Presensi via QR Code dengan validasi waktu 15 menit

---

## 📸 Screenshots

| Login Desktop | Login Mobile |
|:-------------:|:------------:|
| Sliding card animation | Tab-based switching |

| Dashboard Dosen | Dashboard Mahasiswa |
|:---------------:|:-------------------:|
| Statistik & Generate QR | Ringkasan Kehadiran |

| Scan QR | QR Code Display |
|:-------:|:---------------:|
| Camera scanner | 15-minute expiry |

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
│  1. Mahasiswa ajukan izin + upload bukti → /mahasiswa/izin    │
│  2. Dosen approve/reject → /dosen/izin                        │
│  3. Status tercatat di presensi (locked)                      │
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

## 📚 Dokumentasi API

Dokumentasi lengkap API tersedia di file terpisah:

### 📄 [API_DOCUMENTATION.md](./API_DOCUMENTATION.md)

Dokumentasi mencakup:

| Kategori | Endpoint | Deskripsi |
|----------|----------|-----------|
| **Auth** | `/login`, `/logout` | Authentication |
| **Dashboard** | `/dosen/dashboard`, `/mahasiswa/dashboard` | Dashboard views |
| **Matkul** | `/dosen/matkuls` | CRUD Mata Kuliah |
| **Presensi** | `/presences`, `/mahasiswa/scan` | Attendance management |
| **Izin** | `/dosen/izin`, `/mahasiswa/izin` | Permission management |
| **Enrollment** | `/dosen/enrollments`, `/mahasiswa/enrollments` | Course enrollment |
| **QR Code** | `/dosen/qr-code` | QR Code generation |
| **Notifications** | `/notifications` | Notification system |
| **Reports** | `/dosen/reports`, `/mahasiswa/reports` | PDF reports |
| **Analytics** | `/analytics` | Statistics & charts |

### Quick Reference

```bash
# Login
POST /login
Body: { email, password, user_type: "dosen"|"mahasiswa" }

# Generate QR Code
GET /dosen/qr-code?matkul_id=1

# Scan QR (Mahasiswa)
POST /mahasiswa/scan
Body: { token: "qr-token-string" }

# Submit Izin
POST /mahasiswa/izin
Body: { matkul_id, tanggal, alasan, bukti_file }
```

👉 **[Lihat Dokumentasi Lengkap →](./API_DOCUMENTATION.md)**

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
| `GET /dosen/matkuls` | DosenMatkulController | CRUD mata kuliah |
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
├── id, matkul_id, mahasiswa_id, tanggal, status, note, locked, recorded_by

izins
├── id, mahasiswa_id, matkul_id, tanggal, alasan, bukti_file, status, validated_by, validated_at

qr_sessions
├── id, matkul_id, token, expires_at, created_by

notifications
├── id, type, notifiable_type, notifiable_id, data, read_at
```

---

## 🚀 Instalasi

### Requirements
- PHP 8.2+
- Composer
- Node.js & NPM
- MySQL 8.0+

### Langkah Instalasi

```bash
# 1. Clone repository
git clone <repository-url>
cd tubes-webpro

# 2. Install PHP dependencies
composer install

# 3. Install Node dependencies
npm install

# 4. Setup environment
cp .env.example .env
php artisan key:generate

# 5. Konfigurasi database di .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=presensi
DB_USERNAME=root
DB_PASSWORD=

# 6. Jalankan migrations dan seeders
php artisan migrate --seed

# 7. Create storage link
php artisan storage:link

# 8. Build assets
npm run build        # Production
# atau
npm run dev          # Development (hot reload)

# 9. Jalankan server
php artisan serve
```

### Akses via Mobile (Network)

Untuk akses dari HP di jaringan yang sama:

```bash
# Cek IP Address
ipconfig  # Windows
ifconfig  # Mac/Linux

# Jalankan server dengan host
php artisan serve --host=192.168.x.x --port=8000

# Akses dari HP
http://192.168.x.x:8000
```

Aplikasi tersedia di `http://localhost:8000`

---

## 👤 Akun Demo

### Dosen
| Email | Password |
|-------|----------|
| `dosen@example.com` | `password123` |

### Mahasiswa
| Email | Password |
|-------|----------|
| `mahasiswa@example.com` | `password123` |
| `mahasiswa2@example.com` | `password123` |
| ... s/d `mahasiswa10@example.com` | `password123` |

---

## 🛠️ Teknologi

| Kategori | Teknologi |
|----------|-----------|
| **Backend** | Laravel 12 |
| **Frontend** | Bootstrap 5, Custom CSS |
| **Database** | MySQL 8.0 |
| **Icons** | Font Awesome 6 |
| **Charts** | Chart.js |
| **QR Scanner** | Html5-QrCode |
| **PDF Generator** | DomPDF |
| **Font** | Plus Jakarta Sans |

---

## 📁 Struktur Folder

```
tubes-webpro/
├── app/
│   ├── Http/Controllers/
│   │   ├── Dosen/              # Controller khusus dosen
│   │   │   ├── DashboardController.php
│   │   │   ├── IzinController.php
│   │   │   ├── MatkulController.php
│   │   │   └── ScheduleController.php
│   │   ├── Mahasiswa/          # Controller khusus mahasiswa
│   │   │   ├── DashboardController.php
│   │   │   ├── IzinController.php
│   │   │   └── ScanController.php
│   │   ├── AuthController.php
│   │   ├── AnalyticsController.php
│   │   ├── NotificationController.php
│   │   ├── PresenceController.php
│   │   └── ReportController.php
│   ├── Models/                 # Eloquent models
│   │   ├── User.php
│   │   ├── Mahasiswa.php
│   │   ├── Matkul.php
│   │   ├── Enrollment.php
│   │   ├── Presence.php
│   │   ├── Izin.php
│   │   └── QrSession.php
│   └── Notifications/          # Notification classes
│       ├── AttendanceMarked.php
│       ├── EnrollmentApproved.php
│       ├── EnrollmentRequested.php
│       └── IzinSubmitted.php
├── database/
│   ├── migrations/             # Database migrations
│   └── seeders/                # Database seeders
├── resources/
│   ├── css/
│   │   ├── app.css
│   │   └── university.css      # Custom responsive CSS
│   ├── views/
│   │   ├── auth/               # Login view
│   │   ├── dosen/              # Views khusus dosen
│   │   ├── mahasiswa/          # Views khusus mahasiswa
│   │   ├── analytics/          # Analytics views
│   │   ├── reports/            # Report views
│   │   ├── notifications/      # Notification views
│   │   └── layouts/            # Layout utama (responsive)
│   └── js/
├── routes/
│   └── web.php                 # Route definitions
├── public/
│   └── vendor/html5-qrcode/    # QR scanner library
├── API_DOCUMENTATION.md        # 📚 Dokumentasi API
└── README.md                   # 📖 Dokumentasi ini
```

---

## 📝 Catatan Penting

1. **QR Code Expiry**: QR Code berlaku selama 15 menit dari waktu generate
2. **File Upload**: Maksimal ukuran file bukti izin adalah 2MB (PDF/JPG/PNG)
3. **Locked Presence**: Presensi yang sudah divalidasi tidak dapat diubah
4. **Timezone**: Sistem menggunakan timezone Indonesia (Asia/Jakarta)

---

## 🤝 Contributing

1. Fork repository
2. Create feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to branch (`git push origin feature/AmazingFeature`)
5. Open Pull Request

---

## 📄 License

MIT License - Lihat file [LICENSE](LICENSE) untuk detail.

---

<p align="center">
  Made with ❤️ for KITPEYUT University
</p>
