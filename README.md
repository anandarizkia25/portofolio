<div align="center">

# Portofolio — Ananda Rizkia Wulandari

Website portofolio pribadi siswa **Rekayasa Perangkat Lunak (RPL)** di **SMKN 6 Tangerang Selatan** yang berfokus pada **UI/UX Design & Web Development**.

[![Live Website](https://img.shields.io/badge/Live%20Website-Kunjungi%20Portofolio-ec4899?style=for-the-badge&logo=githubpages&logoColor=white)](https://anandarizkia25.github.io/portofolio/)
[![Deploy Status](https://github.com/anandarizkia25/portofolio/actions/workflows/deploy-pages.yml/badge.svg)](https://github.com/anandarizkia25/portofolio/actions/workflows/deploy-pages.yml)

**Link Website Live:** 👉 **https://anandarizkia25.github.io/portofolio/**

</div>

---

## Tentang Website Ini

Portofolio ini dibangun dengan **Laravel** dan **Tailwind CSS**, lalu di-export menjadi situs statis otomatis melalui **GitHub Actions** agar dapat di-hosting secara gratis di **GitHub Pages**.

### Fitur & Bagian Halaman
- **Hero & Status** — Perkenalan singkat, foto profil, dan status ketersediaan (*Terbuka untuk PKL / Magang*).
- **Tentang Saya** — Profil singkat serta ringkasan data sekolah, jurusan, dan minat utama.
- **Skills** — Daftar **Hard Skills** (`HTML & CSS`, `PHP`, `Laravel`, `MySQL`, `Git & GitHub`) dan **Soft Skills** (*Problem Solving*, *Teamwork*, *Komunikasi Efektif*, *Manajemen Waktu*, *Cepat Belajar*).
- **Proyek Pilihan** — Showcase 4 proyek web lengkap dengan preview gambar, deskripsi, teknologi, dan tautan repository.
- **Kontak & Navigasi Responsif** — Tombol kirim email, salin email otomatis ke clipboard, tautan Instagram & GitHub, serta menu mobile.

---

## Proyek yang Ditampilkan

| Proyek | Deskripsi Singkat | Teknologi | Repository |
| :--- | :--- | :--- | :--- |
| **Food Ordering App** | Pemesanan makanan/jajanan hingga konfirmasi pesanan | Laravel, MySQL, Tailwind CSS | [mau-jajan](https://github.com/anandarizkia25/mau-jajan) |
| **System Laundry** | Pemesanan layanan laundry online & pantau status cucian | Laravel, MySQL, Bootstrap | [laundry](https://github.com/anandarizkia25/laundry) |
| **Perpustakaan Digital** | Katalog buku, peminjaman, dan riwayat pengembalian | PHP, MySQL, Tailwind CSS | [perpustakaan-digital](https://github.com/anandarizkia25/perpustakaan-digital) |
| **Tiket Konser** | Pemesanan tiket konser online & pembuatan e-ticket | Laravel, MySQL, JavaScript | [ticket_konser](https://github.com/anandarizkia25/ticket_konser) |

---

## Teknologi yang Digunakan

- **Backend & Templating:** PHP 8.3+, Laravel 13 (Blade)
- **Styling & Build Tools:** Tailwind CSS v4, Vite 8
- **Deployment:** GitHub Actions (`deploy-pages.yml`) & GitHub Pages

---

## Struktur Penting

```text
├── app/
│   ├── Console/Commands/ExportStaticSite.php   # Command export HTML statis & aset
│   └── Http/Controllers/PortfolioController.php # Data profil, skills, dan proyek
├── resources/
│   ├── css/app.css                              # Konfigurasi Tailwind CSS
│   ├── js/app.js                                # Menu mobile & tombol salin email
│   └── views/
│       ├── layouts/app.blade.php                # Layout utama, navbar & footer
│       └── home.blade.php                       # Halaman utama portofolio
├── public/images/                               # Foto profil & screenshot proyek
└── .github/workflows/deploy-pages.yml           # Auto-deploy ke GitHub Pages
```

---

## Menjalankan Secara Lokal

Prasyarat: **PHP >= 8.3**, **Composer**, dan **Node.js**.

```bash
# 1. Install dependencies
composer install
npm install

# 2. Siapkan environment
cp .env.example .env
php artisan key:generate
php artisan migrate

# 3. Build aset frontend & jalankan server lokal
npm run build
php artisan serve
```

Lalu buka `http://127.0.0.1:8000` di browser.

### Export Statis Manual (Opsional)

Untuk menguji hasil build statis GitHub Pages di folder `dist/`:

```bash
ASSET_URL=/portofolio npm run build
php artisan portfolio:export --output=dist --base-url=/portofolio
```

Setiap perubahan yang di-push ke branch `main` akan otomatis di-build dan diperbarui ke **https://anandarizkia25.github.io/portofolio/** oleh GitHub Actions.

---

## Kontak

- **Email:** [nankikia25@gmail.com](mailto:nankikia25@gmail.com)
- **Instagram:** [@anndrzkia](https://instagram.com/anndrzkia)
- **GitHub:** [@anandarizkia25](https://github.com/anandarizkia25)
