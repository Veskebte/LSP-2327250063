# 🎓 BeasiswaKu

BeasiswaKu merupakan Sistem Informasi Pengajuan Beasiswa berbasis web yang dibangun menggunakan **Laravel 12**. Sistem ini membantu mahasiswa memperoleh informasi beasiswa, melakukan pengajuan secara online, mengunggah bukti pembayaran, serta memantau status pengajuan hingga hasil seleksi.

---

## 📌 Fitur Utama

### 👨‍🎓 Mahasiswa

- Registrasi akun
- Login
- Melihat daftar beasiswa
- Melihat detail beasiswa
- Mengajukan beasiswa
- Upload dokumen persyaratan
- Melihat status pengajuan
- Upload bukti pembayaran
- Melihat status pembayaran
- Melihat pengumuman

---

### 👨‍💼 Administrator

- Login Admin
- Dashboard Admin
- CRUD Beasiswa
- CRUD Pengumuman
- Verifikasi akun mahasiswa
- Verifikasi pengajuan beasiswa
- Approve / Reject pengajuan
- Memberikan alasan penolakan
- Verifikasi pembayaran
- Approve / Reject pembayaran
- Melihat seluruh data mahasiswa

---

# 🛠 Teknologi

- Laravel 12
- PHP 8.2
- MySQL
- Bootstrap 5
- Blade Template

---

# 📂 Struktur Fitur

```
Landing Page
│
├── Hero Section
├── Tentang BeasiswaKu
├── Alur Pengajuan
├── Daftar Beasiswa
└── Pengumuman

Authentication
│
├── Register
├── Login
└── Logout

Mahasiswa
│
├── Dashboard
├── Detail Beasiswa
├── Pengajuan
├── Status Pengajuan
├── Pembayaran
└── Profil

Administrator
│
├── Dashboard
├── Manajemen Beasiswa
├── Manajemen Pengumuman
├── Verifikasi Pengguna
├── Verifikasi Pengajuan
└── Verifikasi Pembayaran
```

---

# 🗄 Database

Beberapa tabel utama:

- users
- scholarships
- applications
- payments
- announcements

---

# 📄 Alur Pengajuan

1. Registrasi akun
2. Menunggu verifikasi akun dari admin
3. Login
4. Memilih program beasiswa
5. Mengisi formulir pengajuan
6. Mengunggah dokumen persyaratan
7. Menunggu verifikasi admin
8. Jika diterima, melakukan pembayaran
9. Upload bukti pembayaran
10. Admin melakukan verifikasi pembayaran
11. Pengajuan selesai

---

# 📷 Tampilan Sistem

Landing Page

- Hero Section
- Informasi BeasiswaKu
- Alur Pengajuan
- Daftar Beasiswa
- Pengumuman

Mahasiswa

- Dashboard
- Detail Beasiswa
- Form Pengajuan
- Status Pengajuan
- Pembayaran

Administrator

- Dashboard
- Kelola Beasiswa
- Kelola Pengumuman
- Verifikasi Pengajuan
- Verifikasi Pembayaran

---

# ⚙ Cara Menjalankan Project

Clone repository

```bash
git clone https://github.com/veskebte/beasiswaku.git
```

Masuk ke folder project

```bash
cd beasiswaku
```

Install dependency

```bash
composer install
```

Copy file environment

```bash
cp .env.example .env
```

Migrasi database

```bash
php artisan migrate
```

Jalankan seeder (opsional)

```bash
php artisan db:seed
```

Buat symbolic link storage

```bash
php artisan storage:link
```

Jalankan server

```bash
php artisan serve
```

Buka browser

```
http://127.0.0.1:8000
```

---

# 👤 Akun Demo

## Administrator

```
Email    : agentasch@gmail.com
Password : agent_a
```

## Mahasiswa

```
Email    : nathasyaashari@gmail.com
Password : Pelita10.
```

# 📚 Tujuan Pengembangan

Proyek ini dikembangkan sebagai implementasi Website Pengajuan Beasiswa berbasis web menggunakan Framework Laravel. Sistem dirancang untuk membantu proses pengelolaan beasiswa menjadi lebih efektif, efisien, dan terdokumentasi secara digital.

---

# 📄 Lisensi

Project ini dibuat untuk keperluan pembelajaran, tugas akademik, dan pengembangan sistem informasi menggunakan Framework Laravel.

---

© 2026 BeasiswaKu
