<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio - {{ $profile['name'] ?? 'Web Developer' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFF9FB] text-slate-700 font-sans antialiased selection:bg-pink-100 selection:text-pink-700">

    <!-- Navbar -->
    <nav class="sticky top-0 z-50 bg-white/85 backdrop-blur-md border-b border-pink-200/80">
        <div class="max-w-5xl mx-auto px-6 py-3.5 flex justify-between items-center gap-4">
            <a href="#" class="flex items-center gap-2.5 min-w-0 group">
                <span class="w-8 h-8 rounded-xl bg-gradient-to-br from-pink-400 via-rose-400 to-violet-400 text-white text-xs font-bold flex items-center justify-center shrink-0 shadow-xs group-hover:scale-105 transition">
                    AR
                </span>
                <span class="font-bold text-base sm:text-lg text-slate-800 truncate group-hover:text-pink-500 transition">
                    {{ $profile['name'] }}
                </span>
            </a>

            <div class="hidden sm:flex items-center gap-6 text-sm font-medium text-slate-600 shrink-0">
                <a href="#about" class="hover:text-pink-500 transition">Tentang</a>
                <a href="#skills" class="hover:text-pink-500 transition">Skills</a>
                <a href="#projects" class="hover:text-pink-500 transition">Proyek</a>
                <a href="#contact" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-pink-50 border border-pink-200 text-pink-600 hover:bg-pink-100 transition">
                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                    <span>Kontak</span>
                </a>
            </div>

            <button
                id="mobile-menu-toggle"
                type="button"
                aria-label="Buka menu navigasi"
                aria-expanded="false"
                class="sm:hidden inline-flex items-center justify-center p-2 rounded-xl text-pink-500 hover:bg-pink-50 transition"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>

        <!-- Mobile Menu -->
        <div id="mobile-menu" class="hidden sm:hidden border-t border-pink-100 bg-white px-6 py-3 space-y-1 text-sm font-medium text-slate-600">
            <a href="#about" class="block py-2 hover:text-pink-500 transition">Tentang</a>
            <a href="#skills" class="block py-2 hover:text-pink-500 transition">Skills</a>
            <a href="#projects" class="block py-2 hover:text-pink-500 transition">Proyek</a>
            <a href="#contact" class="block py-2 text-pink-500 font-semibold">Kontak</a>
        </div>
    </nav>

    <!-- Konten Utama -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-pink-50 via-rose-50/70 to-violet-50 border-t border-pink-200/80 text-slate-600 text-sm mt-20">
        <div class="max-w-5xl mx-auto px-6 py-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-center sm:text-left">
            <p class="inline-flex items-center justify-center sm:justify-start gap-1.5 flex-wrap">
                <span>&copy; {{ date('Y') }} {{ $profile['name'] }}</span>
                <svg class="w-4 h-4 text-pink-400 inline" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                </svg>
                <span>RPL {{ $profile['school'] ?? 'SMKN 6 Tangerang Selatan' }}</span>
            </p>
            <div class="flex items-center gap-5 text-slate-600 font-medium">
                <a href="#about" class="hover:text-pink-500 transition">Tentang</a>
                <a href="#skills" class="hover:text-pink-500 transition">Skills</a>
                <a href="#projects" class="hover:text-pink-500 transition">Proyek</a>
                <a href="{{ $profile['github'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-pink-500 transition">GitHub</a>
            </div>
        </div>
    </footer>

</body>
</html>
