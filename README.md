<div align="center">

# 📣 PENGADUANMHS

**Sistem Pengaduan dan Aspirasi Mahasiswa berbasis web**
Laporkan keluhan, lampirkan foto bukti, pantau statusnya, dan terima kabar dari kampus, semuanya dalam satu tempat.

![PHP](https://img.shields.io/badge/PHP-8.3-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-MVC-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-5.7%2B-4479A1?logo=mysql&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-CDN-06B6D4?logo=tailwindcss&logoColor=white)
![Status](https://img.shields.io/badge/status-aktif_dikembangkan-14a05d)

</div>

> **Catatan branch:** branch **`laravel`** (utama) berisi versi terbaru berbasis Laravel.
> Branch **`main`** menyimpan versi awal PHP native sebagai arsip.

---

## 📑 Daftar Isi

- [Tentang Proyek](#-tentang-proyek)
- [Fitur](#-fitur)
- [Tampilan](#-tampilan)
- [Teknologi](#-teknologi)
- [Aturan Sistem](#-aturan-sistem)
- [Struktur Basis Data](#-struktur-basis-data)
- [Instalasi](#-instalasi)
- [Konfigurasi Email](#-konfigurasi-email-lupa-password)
- [Struktur Proyek](#-struktur-proyek)
- [Keamanan](#-keamanan)
- [Rencana Pengembangan](#-rencana-pengembangan)
- [Tim Pengembang](#-tim-pengembang)

---

## 🎯 Tentang Proyek

Pengaduan secara manual membuat pelapor sulit mengetahui apakah laporannya sudah diterima dan sampai mana penanganannya, sementara kampus kesulitan mencatat, memilah, dan menelusuri laporan yang masuk.

**PENGADUANMHS** menjawab masalah itu. Mahasiswa mengirim pengaduan secara daring lengkap dengan foto bukti, dengan pilihan **anonim** atau **privat** untuk menjaga privasi. Admin kampus mengelola laporan, mengubah status, memberi tanggapan resmi, dan mengarsipkan kasus penting. Setiap perkembangan sampai ke pelapor lewat **notifikasi**.

Proyek ini dikembangkan sebagai tugas mata kuliah oleh Kelompok 2, Program Studi Sains Data, UIN Raden Mas Said Surakarta. Versi awal dibuat dengan PHP native, lalu dimigrasikan ke **Laravel** dengan penambahan fitur dan penguatan keamanan.

---

## ✨ Fitur

### 👩‍🎓 Mahasiswa
- **Registrasi dan login** memakai NIM (9 digit), dilengkapi email dan nomor HP.
- **Lupa password** lewat tautan atur ulang yang dikirim ke email.
- **Profil**: ubah nama, nomor HP, dan email jika ada kesalahan saat mendaftar. NIM tidak dapat diubah.
- **Dashboard** berisi statistik laporan pribadi, laporan terbaru, dan **Laporan Komunitas** yang menampilkan foto bukti langsung pada kartu.
- **Buat laporan**: judul, isi, kategori, hingga 5 foto bukti, plus opsi **anonim** dan **privat**.
- **Riwayat laporan** dengan filter status, lengkap dengan detail, foto, dan tanggapan admin.
- **Edit dan hapus** laporan sendiri selama statusnya masih *Menunggu*.
- **Notifikasi dalam aplikasi** (ikon surel dengan penanda jumlah belum dibaca).

### 🛠️ Admin
- **Dashboard** statistik laporan aktif dan laporan terbaru.
- **Statistik aduan**: kategori paling banyak dilaporkan, bulan dengan aduan terbanyak, dan grafik per kategori, per bulan, serta komposisi status.
- **Laporan Masuk** dengan pencarian (judul atau isi), filter status, dan pembagian halaman.
- **Detail laporan**: isi, foto bukti, dan kontak pelapor (disembunyikan untuk laporan anonim).
- **Ubah status** (Menunggu, Diproses, Selesai) dan **beri tanggapan resmi**.
- **Arsip selektif** untuk laporan berstatus *Selesai*, lengkap dengan pesan opsional ke pelapor, serta **pulihkan**.
- **Hapus laporan** beserta fotonya, dengan konfirmasi.

---

## 🖼️ Tampilan

> Letakkan tangkapan layar di folder `docs/img/` lalu sesuaikan nama berkasnya.

| Halaman Pembuka / Login | Dashboard Mahasiswa |
|---|---|
| ![Login](docs/img/login.png) | ![Dashboard Mahasiswa](docs/img/dashboard-mahasiswa.jpeg) |

| Buat Laporan | Laporan Komunitas |
|---|---|
| ![Buat Laporan](docs/img/buat-laporan.png) | ![Laporan Komunitas](docs/img/komunitas.png) |

| Dashboard Admin | Detail Laporan (Admin) |
|---|---|
| ![Dashboard Admin](docs/img/dashboard-admin.jpeg) | ![Detail Admin](docs/img/detail-admin.png) |

---

## 🧰 Teknologi

| Lapisan | Teknologi |
|---|---|
| Bahasa & framework | PHP 8.3, Laravel (pola MVC, Eloquent ORM, migrasi, seeder) |
| Basis data | MySQL 5.7+ / MariaDB (`utf8mb4`) |
| Tampilan | Blade, Tailwind CSS (CDN), JavaScript vanilla |
| Tipografi & ikon | Inter, Space Grotesk, Material Symbols (Google Fonts) |
| Grafik | Chart.js (CDN) |
| Email | SMTP (Gmail) |
| Lingkungan pengembangan | Laragon (Windows) |

---

## 📐 Aturan Sistem

| Topik | Aturan |
|---|---|
| **Status laporan** | `Menunggu` → `Diproses` → `Selesai`. Status awal selalu *Menunggu*. |
| **Edit dan hapus oleh mahasiswa** | Hanya milik sendiri dan hanya saat status *Menunggu*. |
| **Anonim** | Nama pelapor tampil sebagai "Anonim"; nama dan nomor HP disembunyikan dari tampilan admin. |
| **Privat** | Laporan hanya terlihat oleh pelapor dan admin; tidak muncul di Laporan Komunitas. |
| **Foto bukti** | Maksimal 5 foto per laporan, format jpg/jpeg/png/gif, 5 MB per berkas, dicek jenis berkasnya (MIME). |
| **Arsip** | Manual oleh admin, hanya untuk laporan *Selesai*, bersifat selektif (kasus penting atau rumit). Bukan sarana moderasi. |
| **Laporan terarsip** | Hilang dari dashboard admin, Laporan Masuk, dan Laporan Komunitas; tetap ada di halaman Arsip; pemilik tetap melihatnya dengan label "Diarsipkan". |
| **Notifikasi** | Dibuat otomatis saat status berubah, tanggapan ditambahkan, laporan diarsipkan, atau dipulihkan. Hanya di dalam aplikasi. |
| **Peran** | `mahasiswa` (daftar mandiri) dan `admin` (dibuat lewat seeder). |

---

## 🗄️ Struktur Basis Data

```mermaid
erDiagram
    users ||--o{ laporan : "membuat"
    users ||--o{ tanggapan : "menulis (admin)"
    users ||--o{ arsip : "mengarsipkan (admin)"
    users ||--o{ notifikasi : "menerima"
    kategori ||--o{ laporan : "mengelompokkan"
    laporan ||--o{ foto_laporan : "memiliki"
    laporan ||--o{ tanggapan : "memiliki"
    laporan ||--o| arsip : "diarsipkan"
    laporan ||--o{ notifikasi : "memicu"

    users { int id PK
            string nim UK
            string nama_lengkap
            string email UK
            string no_hp
            string role }
    laporan { int id_laporan PK
              int id_user FK
              int id_kategori FK
              string judul
              text isi_laporan
              string status
              string anonim
              string privat }
    kategori { int id_kategori PK
               string nama_kategori }
    foto_laporan { int id_foto PK
                   int id_laporan FK
                   string path_file }
    tanggapan { int id_tanggapan PK
                int id_laporan FK
                int id_admin FK
                text tanggapan }
    arsip { int id_arsip PK
            int id_laporan FK
            int diarsipkan_oleh FK
            text keterangan }
    notifikasi { int id_notifikasi PK
                 int id_user FK
                 int id_laporan FK
                 string tipe
                 datetime dibaca_at }
```

---

## 🚀 Instalasi

**Prasyarat:** PHP 8.3, Composer, MySQL/MariaDB, dan Git.

```bash
# 1. Ambil kode (branch laravel)
git clone -b laravel https://github.com/n4uf4/PENGADUANMHS.git
cd PENGADUANMHS

# 2. Pasang dependensi
composer install

# 3. Salin berkas konfigurasi
cp .env.example .env          # Windows PowerShell: copy .env.example .env
php artisan key:generate
```

Buat database kosong bernama `pengaduanmhs` di MySQL, lalu sesuaikan `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pengaduanmhs
DB_USERNAME=root
DB_PASSWORD=
```

```bash
# 4. Buat tabel dan isi data awal (5 kategori + akun admin)
php artisan migrate --seed

# 5. Tautkan folder penyimpanan foto
php artisan storage:link

# 6. Jalankan
php artisan serve
```

Buka **http://127.0.0.1:8000/login**.

**Akun admin awal** dibuat oleh seeder (`database/seeders/DatabaseSeeder.php`) dengan NIM `111111111`.
Kata sandinya diatur di berkas itu, jadi **ganti sebelum aplikasi dipakai** dan jalankan ulang `php artisan db:seed`.
Mahasiswa mendaftar sendiri lewat halaman `/register`.

---

## ✉️ Konfigurasi Email (Lupa Password)

Fitur lupa password mengirim tautan atur ulang lewat SMTP. Contoh untuk Gmail dengan **App Password** (bukan sandi akun):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=emailkamu@gmail.com
MAIL_PASSWORD=app-password-16-huruf
MAIL_FROM_ADDRESS="emailkamu@gmail.com"
MAIL_FROM_NAME="PENGADUANMHS"
```

Lalu jalankan `php artisan config:clear`.

> ⚠️ **Jangan pernah meng-commit berkas `.env`.** Berkas itu sudah masuk `.gitignore`.
> Akun lama, termasuk admin, perlu mengisi email lewat menu **Profil** agar bisa memakai fitur ini.

---

## 🗂️ Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php            # login, registrasi, logout
│   │   ├── PasswordResetController.php   # lupa dan atur ulang password
│   │   ├── ProfilController.php          # profil pengguna
│   │   ├── Mahasiswa/                    # dashboard, laporan, notifikasi
│   │   └── Admin/                        # dashboard, laporan, arsip
│   ├── Middleware/RoleMiddleware.php     # pembatasan akses per peran
│   └── Requests/StoreLaporanRequest.php  # validasi laporan
└── Models/                               # User, Laporan, Kategori, FotoLaporan,
                                          # Tanggapan, Arsip, Notifikasi
database/
├── migrations/                           # skema basis data
└── seeders/                              # kategori dan akun admin awal
resources/views/
├── layouts/                              # guest, mahasiswa, admin
├── auth/  profil/  mahasiswa/  admin/    # halaman per peran
routes/web.php                            # seluruh rute aplikasi
```

---

## 🔒 Keamanan

- Kata sandi disimpan sebagai **hash bcrypt**; ID sesi diperbarui saat login.
- **Token CSRF** pada semua formulir; aksi pengubah data hanya lewat `POST`/`PATCH`/`PUT`/`DELETE`.
- **Validasi masukan** lewat Form Request dan aturan validasi Laravel.
- **Eloquent / query builder** dengan parameter terikat untuk mencegah SQL injection.
- **Escape keluaran otomatis** oleh Blade untuk mencegah XSS.
- Pembatasan akses per peran dengan **middleware**; mahasiswa hanya dapat mengelola laporan miliknya.
- Unggahan foto divalidasi jenis berkas, ukuran, dan jumlahnya; nama berkas dibuat unik oleh sistem.
- Pesan lupa password dibuat seragam agar email yang terdaftar tidak dapat ditebak.

---

## 🗺️ Rencana Pengembangan

- [ ] Pembatasan percobaan login (*rate limiting*)
- [ ] Edit laporan yang mendukung penggantian foto serta opsi anonim/privat
- [ ] Notifikasi lewat email atau SMS
- [ ] Pengarsipan otomatis laporan Selesai setelah jangka waktu tertentu
- [ ] Moderasi laporan bermasalah (status *Ditolak*) dan penanda prioritas
- [ ] Verifikasi NIM dengan data akademik kampus
- [ ] Pengelolaan akun admin lewat antarmuka

---

## 👥 Tim Pengembang

**Kelompok 2 · Sains Data · UIN Raden Mas Said Surakarta**

| Nama | NIM |
|---|---|
| Naufal Faaiq Alluqman | 257411023 |
| Hafiizh Awwaludin Al Qohhaar | 257411026 |
| Damar Januar Jorgie Marseno | 257411031 |
| Hani Nuraini | 257411032 |
| Syifa Mutia Rahmah | 257411039 |

**Dosen pengampu:** Wildan Nadiyah Ahsan, M.Kom.

---

<div align="center">

Dibuat untuk keperluan pembelajaran · Dibangun dengan Laravel

</div>
