<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        $profile = [
            'name' => 'Ananda Rizkia Wulandari',
            'role' => 'Siswa Rekayasa Perangkat Lunak | SMKN 6 Tangerang Selatan',
            'summary' => 'Siswa jurusan RPL yang antusias belajar UI/UX Design dan Web Development dengan Laravel serta Tailwind CSS.',
            'bio' => 'Saya adalah siswa jurusan Rekayasa Perangkat Lunak (RPL) di SMKN 6 Tangerang Selatan dengan ketertarikan besar pada dunia UI/UX Design dan Web Development. Bagi saya, website yang baik tidak hanya sekadar berjalan secara fungsional di balik layar, tetapi juga harus memiliki tampilan visual yang estetis, rapi, dan mudah digunakan oleh siapa saja. Melalui jurusan ini, saya terbiasa menerjemahkan ide desain antarmuka menjadi aplikasi web yang interaktif dan responsif menggunakan teknologi seperti Laravel dan CSS.',
            'school' => 'SMKN 6 Tangerang Selatan',
            'major' => 'Rekayasa Perangkat Lunak (RPL)',
            'focus' => 'UI/UX Design & Web Development',
            'status' => 'Terbuka untuk PKL / Magang',
            'photo' => 'images/profil.jpeg',
            'email' => 'nankikia25@gmail.com',
            'github' => 'https://github.com/anandarizkia25',
            'instagram' => 'https://instagram.com/ikbarrrrrrrrrrr',
        ];

        $hardSkills = [
            [
                'name' => 'HTML & CSS',
                'note' => 'Struktur halaman & layout responsif',
                'level' => 'Terbiasa',
                'icon' => 'code',
                'accent' => 'orange',
            ],
            [
                'name' => 'CSS',
                'note' => 'Styling antarmuka cepat & rapi',
                'level' => 'Terbiasa',
                'icon' => 'palette',
                'accent' => 'sky',
            ],
            [
                'name' => 'PHP',
                'note' => 'Logika pemrograman sisi server',
                'level' => 'Menengah',
                'icon' => 'terminal',
                'accent' => 'violet',
            ],
            [
                'name' => 'Laravel',
                'note' => 'Pengembangan web berbasis MVC',
                'level' => 'Terbiasa',
                'icon' => 'layers',
                'accent' => 'rose',
            ],
            [
                'name' => 'MySQL',
                'note' => 'Perancangan & query database',
                'level' => 'Terbiasa',
                'icon' => 'database',
                'accent' => 'amber',
            ],
            [
                'name' => 'Git & GitHub',
                'note' => 'Pengelolaan kode & kolaborasi',
                'level' => 'Terbiasa',
                'icon' => 'git',
                'accent' => 'slate',
            ],
        ];

        $softSkills = [
            [
                'name' => 'Problem Solving',
                'note' => 'Teliti mencari solusi saat kode error',
                'icon' => 'lightbulb',
            ],
            [
                'name' => 'Teamwork',
                'note' => 'Nyaman berdiskusi & kerja tim',
                'icon' => 'users',
            ],
            [
                'name' => 'Komunikasi Efektif',
                'note' => 'Menyampaikan ide secara jelas',
                'icon' => 'chat',
            ],
            [
                'name' => 'Manajemen Waktu',
                'note' => 'Menjaga tugas selesai tepat waktu',
                'icon' => 'clock',
            ],
            [
                'name' => 'Cepat Belajar',
                'note' => 'Adaptif mencoba teknologi baru',
                'icon' => 'sparkles',
            ],
        ];

        $projects = [
            [
                'title' => 'Food Ordering App',
                'desc' => 'Aplikasi pemesanan makanan berbasis web dengan alur pilih menu jajanan, melakukan pembayaran, hingga proses konfirmasi pesanan.',
                'image' => 'images/project1.webp',
                'tech' => ['Laravel', 'MySQL', 'Tailwind CSS'],
                'link' => 'https://github.com/anandarizkia25/mau-jajan',
            ],
            [
                'title' => 'System Laundry',
                'desc' => 'Aplikasi layanan pemesanan laundry online untuk memilih paket cucian, input berat/jumlah pakaian, dan memantau status pengerjaan.',
                'image' => 'images/project2.webp',
                'tech' => ['Laravel', 'MySQL', 'Bootstrap'],
                'link' => 'https://github.com/anandarizkia25/laundry',
            ],
            [
                'title' => 'Perpustakaan Digital',
                'desc' => 'Sistem perpustakaan digital yang memudahkan siswa mencari katalog buku, mengajukan peminjaman, dan mencatat riwayat pengembalian.',
                'image' => 'images/project3.webp',
                'tech' => ['PHP', 'MySQL', 'Tailwind CSS'],
                'link' => 'https://github.com/anandarizkia25/perpustakaan-digital',
            ],
            [
                'title' => 'Tiket Konser',
                'desc' => 'Platform pemesanan tiket konser online dengan fitur pemilihan kategori tiket, jumlah pembelian, dan pembuatan bukti e-ticket.',
                'image' => 'images/project4.webp',
                'tech' => ['Laravel', 'MySQL', 'JavaScript'],
                'link' => 'https://github.com/anandarizkia25/ticket_konser',
            ],
        ];

        return view('home', compact('profile', 'hardSkills', 'softSkills', 'projects'));
    }
}
