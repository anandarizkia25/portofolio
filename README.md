# Portofolio — Ananda Rizkia Wulandari

[![Live Website](https://img.shields.io/badge/Live%20Website-Buka%20Portofolio-ec4899?style=for-the-badge&logo=githubpages&logoColor=white)](https://anandarizkia25.github.io/portofolio/)

**Klik langsung untuk membuka website:**  
👉 **https://anandarizkia25.github.io/portofolio/**

Website portofolio pribadi milik **Ananda Rizkia Wulandari** (Siswa Rekayasa Perangkat Lunak — SMKN 6 Tangerang Selatan) yang dibangun menggunakan **Laravel**, **Tailwind CSS**, dan **Vite**, serta dipublikasikan otomatis ke **GitHub Pages** melalui GitHub Actions.

## Menjalankan Secara Lokal

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
npm run build
php artisan serve
```

## Export Statis (GitHub Pages)

```bash
php artisan portfolio:export --output=dist --base-url=/portofolio
```
