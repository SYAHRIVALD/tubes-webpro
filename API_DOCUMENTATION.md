# 📚 API Documentation - KITPEYUT University Attendance System

Dokumentasi API untuk Sistem Presensi Digital KITPEYUT University.

**Base URL:** `http://localhost:8000` atau `http://{server-ip}:8000`

---

## 📋 Daftar Isi

1. [Authentication](#authentication)
2. [Dashboard](#dashboard)
3. [Mata Kuliah](#mata-kuliah)
4. [Presensi](#presensi)
5. [Izin](#izin)
6. [Enrollment](#enrollment)
7. [QR Code](#qr-code)
8. [Notifications](#notifications)
9. [Reports](#reports)
10. [Analytics](#analytics)

---

## 🔐 Authentication

### Login

Melakukan login ke sistem.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/login` |
| **Auth Required** | No |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `email` | string | Yes | Email pengguna |
| `password` | string | Yes | Password pengguna |
| `user_type` | string | Yes | Tipe user: `dosen` atau `mahasiswa` |
| `remember` | boolean | No | Remember me option |

**Example Request:**
```json
{
    "email": "dosen@example.com",
    "password": "password123",
    "user_type": "dosen",
    "remember": true
}
```

**Success Response:**
- **Code:** `302 Redirect`
- **Redirect:** `/dosen/dashboard` (untuk dosen) atau `/mahasiswa/dashboard` (untuk mahasiswa)

**Error Response:**
- **Code:** `422 Validation Error`
```json
{
    "errors": {
        "email": ["Email atau password salah"]
    }
}
```

---

### Logout

Melakukan logout dari sistem.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/logout` |
| **Auth Required** | Yes |

**Success Response:**
- **Code:** `302 Redirect`
- **Redirect:** `/login`

---

### Forgot Password

Mengirim email reset password.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/forgot-password` |
| **Auth Required** | No |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `email` | string | Yes | Email pengguna terdaftar |

---

### Reset Password

Mengatur password baru.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/reset-password` |
| **Auth Required** | No |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `token` | string | Yes | Token reset dari email |
| `email` | string | Yes | Email pengguna |
| `password` | string | Yes | Password baru |
| `password_confirmation` | string | Yes | Konfirmasi password baru |

---

## 📊 Dashboard

### Dashboard Dosen

Menampilkan dashboard dosen dengan statistik.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/dashboard` |
| **Auth Required** | Yes (Role: dosen) |

**Response Data:**

| Field | Type | Description |
|-------|------|-------------|
| `matkuls` | array | Daftar mata kuliah yang diajar |
| `totalMahasiswa` | integer | Total mahasiswa unik |
| `attendanceStats` | object | Statistik kehadiran per matkul |
| `chartLabels` | array | Label untuk chart |
| `chartData` | array | Data untuk chart |
| `mahasiswaCounts` | object | Jumlah mahasiswa per matkul |
| `todaysMatkuls` | array | Mata kuliah hari ini |
| `notifications` | array | Notifikasi izin terbaru |

---

### Dashboard Mahasiswa

Menampilkan dashboard mahasiswa dengan ringkasan kehadiran.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/mahasiswa/dashboard` |
| **Auth Required** | Yes (Role: mahasiswa) |

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | No | Filter berdasarkan mata kuliah |

**Response Data:**

| Field | Type | Description |
|-------|------|-------------|
| `mahasiswa` | object | Data mahasiswa |
| `matkuls` | array | Daftar mata kuliah yang diambil |
| `selectedData` | object | Data kehadiran matkul terpilih |
| `selectedMatkulId` | integer | ID matkul terpilih |
| `todaysMatkuls` | array | Mata kuliah hari ini |

**Selected Data Object:**

| Field | Type | Description |
|-------|------|-------------|
| `matkul` | object | Data mata kuliah |
| `hadir` | integer | Jumlah hadir |
| `izin` | integer | Jumlah izin |
| `sakit` | integer | Jumlah sakit |
| `alpha` | integer | Jumlah alpha |
| `total` | integer | Total presensi |
| `percentage` | float | Persentase kehadiran |
| `presences` | array | Riwayat presensi |

---

## 📚 Mata Kuliah

### Daftar Mata Kuliah Dosen

Mendapatkan semua mata kuliah yang diajar oleh dosen.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/matkuls` |
| **Auth Required** | Yes (Role: dosen) |

---

### Tambah Mata Kuliah

Menambah mata kuliah baru.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/dosen/matkuls` |
| **Auth Required** | Yes (Role: dosen) |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `kode` | string | Yes | Kode mata kuliah (contoh: MK001) |
| `nama` | string | Yes | Nama mata kuliah |
| `hari` | string | Yes | Hari perkuliahan (senin, selasa, dst) |
| `jam` | string | Yes | Jam perkuliahan (contoh: 08:00-10:00) |
| `semester` | integer | Yes | Semester |
| `credits` | integer | Yes | Jumlah SKS |

**Example Request:**
```json
{
    "kode": "MK001",
    "nama": "Pemrograman Web",
    "hari": "senin",
    "jam": "08:00-10:00",
    "semester": 5,
    "credits": 3
}
```

**Success Response:**
- **Code:** `302 Redirect`
- **Redirect:** `/dosen/dashboard`
- **Flash Message:** `Mata kuliah berhasil ditambahkan.`

---

### Update Mata Kuliah

Mengubah data mata kuliah.

| Attribute | Value |
|-----------|-------|
| **Method** | `PUT` |
| **URL** | `/dosen/matkuls/{id}` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID mata kuliah |

**Request Body:** (sama dengan Tambah Mata Kuliah)

---

### Hapus Mata Kuliah

Menghapus mata kuliah beserta data terkait.

| Attribute | Value |
|-----------|-------|
| **Method** | `DELETE` |
| **URL** | `/dosen/matkuls/{id}` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID mata kuliah |

**Note:** Menghapus juga data presensi dan enrollment terkait.

---

## ✅ Presensi

### Daftar Presensi

Menampilkan tabel presensi per mata kuliah dan tanggal.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/presences` |
| **Auth Required** | Yes (Role: dosen) |

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | No | ID mata kuliah (default: matkul pertama) |
| `tanggal` | date | No | Tanggal presensi (default: hari ini) |

**Response Data:**

| Field | Type | Description |
|-------|------|-------------|
| `matkuls` | array | Daftar mata kuliah dosen |
| `matkul` | object | Mata kuliah terpilih |
| `mahasiswas` | array | Daftar mahasiswa enrolled |
| `presences` | object | Data presensi per mahasiswa |
| `tanggal` | string | Tanggal terpilih |

---

### Simpan Presensi

Menyimpan data presensi mahasiswa.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/presences` |
| **Auth Required** | Yes (Role: dosen) |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | Yes | ID mata kuliah |
| `tanggal` | date | Yes | Tanggal presensi |
| `presences` | array | Yes | Array data presensi |

**Presences Array Item:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `mahasiswa_id` | integer | Yes | ID mahasiswa |
| `status` | string | Yes | Status: `hadir`, `izin`, `sakit`, `alpha` |
| `note` | string | No | Catatan (opsional) |

**Example Request:**
```json
{
    "matkul_id": 1,
    "tanggal": "2025-12-23",
    "presences": [
        {
            "mahasiswa_id": 1,
            "status": "hadir"
        },
        {
            "mahasiswa_id": 2,
            "status": "alpha"
        }
    ]
}
```

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Presensi berhasil disimpan`

**Note:** Sistem akan mengirim notifikasi ke mahasiswa jika status berubah.

---

### Scan QR untuk Presensi (Mahasiswa)

Mahasiswa melakukan presensi dengan scan QR.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/mahasiswa/scan` |
| **Auth Required** | Yes (Role: mahasiswa) |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `token` | string | Yes | Token dari QR Code |

**Example Request:**
```json
{
    "token": "a1b2c3d4e5f6..."
}
```

**Success Response:**
- **Code:** `302 Redirect`
- **Redirect:** `/mahasiswa/dashboard`
- **Flash Message:** `Absensi berhasil (QR)`

**Error Responses:**
- `QR tidak valid atau sudah kadaluarsa`
- `Anda tidak terdaftar di mata kuliah ini`
- `Presensi hari ini sudah dikunci dan tidak dapat diubah`

---

## 📝 Izin

### Form Ajukan Izin (Mahasiswa)

Menampilkan form untuk mengajukan izin.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/mahasiswa/izin` |
| **Auth Required** | Yes (Role: mahasiswa) |

---

### Submit Izin (Mahasiswa)

Mengajukan izin ketidakhadiran.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/mahasiswa/izin` |
| **Auth Required** | Yes (Role: mahasiswa) |
| **Content-Type** | `multipart/form-data` |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | Yes | ID mata kuliah |
| `tanggal` | date | Yes | Tanggal izin |
| `alasan` | string | No | Alasan izin (max: 500 char) |
| `bukti_file` | file | Yes | File bukti (PDF/JPG/PNG, max: 2MB) |

**Validasi:**
- Tanggal izin harus sesuai hari jadwal mata kuliah
- Tidak bisa mengajukan izin untuk hari yang sudah lewat

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Izin berhasil diajukan`

**Note:** Sistem akan mengirim notifikasi ke dosen pengampu.

---

### Daftar Izin (Dosen)

Menampilkan daftar izin mahasiswa untuk validasi.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/izin` |
| **Auth Required** | Yes (Role: dosen) |

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | No | Filter berdasarkan mata kuliah |

---

### Approve Izin

Menyetujui izin mahasiswa.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/dosen/izin/{id}/approve` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID izin |

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Izin berhasil disetujui dan presensi diperbarui`

**Note:** Secara otomatis mengubah status presensi menjadi `izin` dan mengunci record.

---

### Reject Izin

Menolak izin mahasiswa.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/dosen/izin/{id}/reject` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID izin |

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Izin berhasil ditolak dan presensi diperbarui`

**Note:** Secara otomatis mengubah status presensi menjadi `alpha` dan mengunci record.

---

### Lihat Bukti Izin

Menampilkan file bukti izin.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/izin/{id}/bukti` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `id` | integer | Yes | ID izin |

**Success Response:**
- **Code:** `200 OK`
- **Content-Type:** sesuai file (PDF/Image)
- **Body:** File binary

---

## 📋 Enrollment

### Daftar Enrollment (Mahasiswa)

Menampilkan mata kuliah yang tersedia dan status enrollment.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/mahasiswa/enrollments` |
| **Auth Required** | Yes (Role: mahasiswa) |

**Response Data:**

| Field | Type | Description |
|-------|------|-------------|
| `availableMatkuls` | array | Semua mata kuliah yang tersedia |
| `enrollments` | array | Status enrollment mahasiswa |

**Enrollment Status:** `pending`, `approved`, `rejected`

---

### Request Enrollment

Mengajukan permintaan enrollment ke mata kuliah.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/mahasiswa/enrollments/{matkul}` |
| **Auth Required** | Yes (Role: mahasiswa) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul` | integer | Yes | ID mata kuliah |

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Permintaan enrollment berhasil diajukan`

**Error Response:**
- `Anda sudah mengajukan permintaan untuk mata kuliah ini`

**Note:** Sistem akan mengirim notifikasi ke dosen pengampu.

---

### Daftar Request Enrollment (Dosen)

Menampilkan permintaan enrollment yang pending.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/enrollments` |
| **Auth Required** | Yes (Role: dosen) |

---

### Approve Enrollment

Menyetujui permintaan enrollment.

| Attribute | Value |
|-----------|-------|
| **Method** | `PATCH` |
| **URL** | `/dosen/enrollments/{enrollment}/approve` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `enrollment` | integer | Yes | ID enrollment |

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Enrollment request approved`

**Note:** Sistem akan mengirim notifikasi ke mahasiswa.

---

### Reject Enrollment

Menolak permintaan enrollment.

| Attribute | Value |
|-----------|-------|
| **Method** | `PATCH` |
| **URL** | `/dosen/enrollments/{enrollment}/reject` |
| **Auth Required** | Yes (Role: dosen) |

**URL Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `enrollment` | integer | Yes | ID enrollment |

**Success Response:**
- **Code:** `302 Redirect`
- **Flash Message:** `Enrollment request rejected`

---

## 📱 QR Code

### Generate QR Code

Membuat QR Code untuk presensi.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/qr-code` |
| **Auth Required** | Yes (Role: dosen) |

**Query Parameters:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | No | ID mata kuliah (default: matkul pertama) |

**Response Data:**

| Field | Type | Description |
|-------|------|-------------|
| `token` | string | Token unik untuk QR |
| `expiresAt` | datetime | Waktu kadaluarsa |
| `expiresAtTimestamp` | integer | Timestamp dalam milliseconds |
| `matkulId` | integer | ID mata kuliah |
| `matkuls` | array | Daftar mata kuliah |

**Note:** QR Code berlaku selama **15 menit** dari waktu generate.

---

## 🔔 Notifications

### Daftar Notifikasi

Menampilkan semua notifikasi pengguna.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/notifications` |
| **Auth Required** | Yes |

---

### Mark as Read

Menandai notifikasi sebagai sudah dibaca.

| Attribute | Value |
|-----------|-------|
| **Method** | `PATCH` |
| **URL** | `/notifications/{notification}/read` |
| **Auth Required** | Yes |

---

### Mark All as Read

Menandai semua notifikasi sebagai sudah dibaca.

| Attribute | Value |
|-----------|-------|
| **Method** | `PATCH` |
| **URL** | `/notifications/mark-all-read` |
| **Auth Required** | Yes |

---

### Delete Notification

Menghapus notifikasi.

| Attribute | Value |
|-----------|-------|
| **Method** | `DELETE` |
| **URL** | `/notifications/{notification}` |
| **Auth Required** | Yes |

---

### Get Unread Count

Mendapatkan jumlah notifikasi yang belum dibaca.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/notifications/unread-count` |
| **Auth Required** | Yes |

**Success Response:**
```json
{
    "count": 5
}
```

---

## 📈 Reports

### Laporan Dosen

Menampilkan dan generate laporan kehadiran.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/dosen/reports` |
| **Auth Required** | Yes (Role: dosen) |

---

### Generate Laporan

Membuat laporan dalam format PDF.

| Attribute | Value |
|-----------|-------|
| **Method** | `POST` |
| **URL** | `/dosen/reports/generate` |
| **Auth Required** | Yes (Role: dosen) |

**Request Body:**

| Parameter | Type | Required | Description |
|-----------|------|----------|-------------|
| `matkul_id` | integer | Yes | ID mata kuliah |
| `start_date` | date | No | Tanggal mulai |
| `end_date` | date | No | Tanggal akhir |

**Success Response:**
- **Code:** `200 OK`
- **Content-Type:** `application/pdf`
- **Body:** PDF file

---

### Laporan Mahasiswa

Menampilkan laporan kehadiran mahasiswa.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/mahasiswa/reports` |
| **Auth Required** | Yes (Role: mahasiswa) |

---

## 📊 Analytics

### Analytics Dashboard

Menampilkan analytics dan statistik sistem.

| Attribute | Value |
|-----------|-------|
| **Method** | `GET` |
| **URL** | `/analytics` |
| **Auth Required** | Yes |

---

## 🔒 Status Codes

| Code | Description |
|------|-------------|
| `200` | OK - Request berhasil |
| `302` | Redirect - Redirect ke halaman lain |
| `401` | Unauthorized - Belum login |
| `403` | Forbidden - Tidak memiliki akses |
| `404` | Not Found - Resource tidak ditemukan |
| `422` | Validation Error - Input tidak valid |
| `500` | Server Error - Error di server |

---

## 📝 Tipe Notifikasi

| Type | Description | Recipient |
|------|-------------|-----------|
| `IzinSubmitted` | Mahasiswa mengajukan izin | Dosen |
| `AttendanceMarked` | Presensi ditandai/diubah | Mahasiswa |
| `EnrollmentRequested` | Request enrollment baru | Dosen |
| `EnrollmentApproved` | Enrollment disetujui | Mahasiswa |

---

## 💻 Contoh Penggunaan

### Alur Login Dosen

```bash
# 1. Login
POST /login
Content-Type: application/x-www-form-urlencoded

email=dosen@example.com&password=password&user_type=dosen

# 2. Redirect ke Dashboard
GET /dosen/dashboard

# 3. Generate QR untuk Presensi
GET /dosen/qr-code?matkul_id=1

# 4. Input Presensi Manual
POST /presences
Content-Type: application/x-www-form-urlencoded

matkul_id=1&tanggal=2025-12-23&presences[0][mahasiswa_id]=1&presences[0][status]=hadir
```

### Alur Presensi Mahasiswa

```bash
# 1. Login
POST /login
Content-Type: application/x-www-form-urlencoded

email=mahasiswa@example.com&password=password&user_type=mahasiswa

# 2. Buka Scanner
GET /mahasiswa/scan

# 3. Submit Token QR
POST /mahasiswa/scan
Content-Type: application/x-www-form-urlencoded

token=a1b2c3d4e5f6...

# 4. Redirect ke Dashboard dengan Flash Message
GET /mahasiswa/dashboard
```

---

## 📌 Notes

1. **CSRF Token**: Semua request POST/PUT/PATCH/DELETE memerlukan CSRF token
2. **Session**: Sistem menggunakan session-based authentication
3. **File Upload**: Maksimal ukuran file adalah 2MB
4. **QR Expiry**: QR Code berlaku 15 menit
5. **Timezone**: Sistem menggunakan timezone Indonesia (Asia/Jakarta)

---

**Last Updated:** December 2025
**Version:** 1.0.0

