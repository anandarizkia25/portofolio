@extends('layouts.app')

@section('content')
@php
    $accentClasses = [
        'orange' => [
            'card' => 'bg-orange-50/45 hover:bg-white border-orange-200/90 hover:border-orange-300',
            'iconBg' => 'bg-orange-100/80 text-orange-500 border-orange-200',
            'badge' => 'bg-orange-100/70 text-orange-700 border-orange-200',
        ],
        'sky' => [
            'card' => 'bg-sky-50/45 hover:bg-white border-sky-200/90 hover:border-sky-300',
            'iconBg' => 'bg-sky-100/80 text-sky-500 border-sky-200',
            'badge' => 'bg-sky-100/70 text-sky-700 border-sky-200',
        ],
        'violet' => [
            'card' => 'bg-violet-50/45 hover:bg-white border-violet-200/90 hover:border-violet-300',
            'iconBg' => 'bg-violet-100/80 text-violet-500 border-violet-200',
            'badge' => 'bg-violet-100/70 text-violet-700 border-violet-200',
        ],
        'rose' => [
            'card' => 'bg-pink-50/45 hover:bg-white border-pink-200/90 hover:border-pink-300',
            'iconBg' => 'bg-pink-100/80 text-pink-500 border-pink-200',
            'badge' => 'bg-pink-100/70 text-pink-700 border-pink-200',
        ],
        'amber' => [
            'card' => 'bg-amber-50/45 hover:bg-white border-amber-200/90 hover:border-amber-300',
            'iconBg' => 'bg-amber-100/80 text-amber-500 border-amber-200',
            'badge' => 'bg-amber-100/70 text-amber-700 border-amber-200',
        ],
        'slate' => [
            'card' => 'bg-teal-50/40 hover:bg-white border-teal-200/90 hover:border-teal-300',
            'iconBg' => 'bg-teal-100/80 text-teal-600 border-teal-200',
            'badge' => 'bg-teal-100/70 text-teal-700 border-teal-200',
        ],
    ];
@endphp

<!-- HERO SECTION -->
<section class="bg-gradient-to-b from-pink-50/90 via-rose-50/45 to-violet-50/40 border-b border-pink-200/70">
    <div class="max-w-5xl mx-auto px-6 py-14 md:py-20 flex flex-col-reverse md:flex-row items-center justify-between gap-10 md:gap-12">
        <div class="flex-1 text-center md:text-left">
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-white border border-pink-200 shadow-xs text-xs font-semibold text-pink-600">
                <svg class="w-3.5 h-3.5 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l2.09 6.26L20 10l-5.91 1.74L12 18l-2.09-6.26L4 10l5.91-1.74L12 2z" />
                </svg>
                <span>{{ $profile['status'] }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-slate-800 mt-4 leading-tight tracking-tight">
                {{ $profile['name'] }}
            </h1>
            <p class="text-base sm:text-lg text-pink-500 mt-2.5 font-semibold">
                {{ $profile['role'] }}
            </p>
            <p class="text-slate-600 mt-4 text-sm sm:text-base leading-relaxed max-w-xl mx-auto md:mx-0">
                {{ $profile['summary'] }}
            </p>

            <div class="mt-7 flex flex-wrap justify-center md:justify-start gap-3">
                <a href="#projects" class="inline-flex items-center gap-2 px-5 py-2.5 bg-pink-500 text-white text-sm font-semibold rounded-xl shadow-sm hover:bg-pink-600 transition">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                    </svg>
                    <span>Lihat Proyek</span>
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                    </svg>
                </a>
                <a href="#contact" class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-pink-200 text-pink-700 text-sm font-semibold rounded-xl shadow-xs hover:bg-pink-50 transition">
                    <svg class="w-4 h-4 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                    </svg>
                    <span>Hubungi Saya</span>
                </a>
            </div>
        </div>

        <div class="relative w-44 h-44 sm:w-52 sm:h-52 md:w-64 md:h-64 shrink-0">
            <div class="absolute inset-0 bg-gradient-to-br from-pink-200/80 via-rose-200/70 to-violet-200/80 rounded-3xl rotate-3"></div>
            <img
                src="{{ asset($profile['photo']) }}"
                alt="Foto Profil {{ $profile['name'] }}"
                class="relative w-full h-full object-cover rounded-3xl shadow-lg border-4 border-white"
            >
            <div class="absolute -bottom-2 -right-2 w-10 h-10 rounded-2xl bg-white border border-pink-200 shadow-sm flex items-center justify-center text-pink-400">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                </svg>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT SECTION -->
<section id="about" class="bg-white py-16 md:py-20 border-b border-pink-100 scroll-mt-16">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-pink-50 border border-pink-200 text-pink-600 font-semibold text-xs uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                </svg>
                <span>Tentang Saya</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 mt-3">Mengenal Lebih Dekat</h2>
        </div>

        <div class="mt-10 grid grid-cols-1 lg:grid-cols-5 gap-6 items-stretch">
            <!-- Kolom Bio -->
            <div class="lg:col-span-3 bg-rose-50/45 border border-pink-200 rounded-3xl shadow-sm p-6 sm:p-7 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-3.5 mb-4 border-b border-pink-200/80">
                        <h3 class="text-sm font-bold uppercase tracking-wider text-pink-700 flex items-center gap-2">
                            <svg class="w-4 h-4 text-pink-500" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                            </svg>
                            <span>Profil Singkat</span>
                        </h3>
                        <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-white border border-pink-200 text-pink-600">
                            Siswa RPL
                        </span>
                    </div>
                    <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                        {{ $profile['bio'] }}
                    </p>
                </div>
            </div>

            <!-- Kolom Info Pendidikan & Minat -->
            <div class="lg:col-span-2 bg-violet-50/45 border border-violet-200 rounded-3xl shadow-sm p-5 sm:p-6 flex flex-col justify-between gap-3.5">
                <div class="pb-2 border-b border-violet-200/80 flex items-center gap-2">
                    <svg class="w-4 h-4 text-violet-500" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                    </svg>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-violet-700">Ringkasan Data</h3>
                </div>

                <div class="bg-white border border-pink-200/90 rounded-2xl p-4 shadow-2xs flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-pink-50 border border-pink-200 text-pink-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z" />
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422A12.083 12.083 0 0112 21a12.083 12.083 0 01-6.16-10.422L12 14z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-pink-500">Sekolah</p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $profile['school'] }}</p>
                    </div>
                </div>

                <div class="bg-white border border-sky-200/90 rounded-2xl p-4 shadow-2xs flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-sky-50 border border-sky-200 text-sky-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-sky-600">Jurusan</p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $profile['major'] }}</p>
                    </div>
                </div>

                <div class="bg-white border border-violet-200/90 rounded-2xl p-4 shadow-2xs flex items-start gap-3.5">
                    <div class="w-10 h-10 rounded-xl bg-violet-50 border border-violet-200 text-violet-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-semibold text-violet-600">Minat Utama</p>
                        <p class="text-sm font-bold text-slate-800 mt-0.5">{{ $profile['focus'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SKILLS SECTION -->
<section id="skills" class="bg-gradient-to-b from-violet-50/45 via-pink-50/35 to-rose-50/35 py-16 md:py-20 border-b border-pink-100 scroll-mt-16">
    <div class="max-w-5xl mx-auto px-6">
        <div class="text-center max-w-2xl mx-auto">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-violet-50 border border-violet-200 text-violet-600 font-semibold text-xs uppercase tracking-wider">
                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 2l2.4 7.2H22l-6 4.4 2.3 7.2L12 16.4l-6.3 4.4L8 13.6 2 9.2h7.6L12 2z" />
                </svg>
                <span>Kemampuan</span>
            </span>
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 mt-3">Skills & Kebiasaan Kerja</h2>
            <p class="text-slate-600 text-sm sm:text-base mt-2">
                Teknologi yang saya pelajari di jurusan RPL serta sikap kerja saat mengerjakan proyek.
            </p>
        </div>

        <!-- Container Hard Skills -->
        <div class="mt-10 bg-white rounded-3xl border border-pink-200/90 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-4 mb-6 border-b border-pink-100">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-pink-50 border border-pink-200 text-pink-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Hard Skills</h3>
                        <p class="text-xs text-slate-500">Bahasa pemrograman, framework, dan tools web</p>
                    </div>
                </div>
                <span class="self-start sm:self-auto inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-pink-50 text-pink-600 border border-pink-200">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                    </svg>
                    <span>Teknis &amp; Tools</span>
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($hardSkills as $skill)
                    @php
                        $style = $accentClasses[$skill['accent']] ?? $accentClasses['slate'];
                    @endphp
                    <div class="rounded-2xl p-5 border shadow-2xs hover:shadow-md hover:-translate-y-0.5 transition duration-200 {{ $style['card'] }}">
                        <div class="flex items-start justify-between gap-3">
                            <div class="w-10 h-10 rounded-xl border flex items-center justify-center shrink-0 {{ $style['iconBg'] }}">
                                @switch($skill['icon'])
                                    @case('code')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 18l6-6-6-6M8 6l-6 6 6 6" />
                                        </svg>
                                        @break
                                    @case('palette')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                                        </svg>
                                        @break
                                    @case('terminal')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        @break
                                    @case('layers')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 2l9 4.5-9 4.5-9-4.5L12 2zm0 9l9 4.5-9 4.5-9-4.5 9-4.5z" />
                                        </svg>
                                        @break
                                    @case('database')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <ellipse cx="12" cy="5" rx="8" ry="3" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 5v14c0 1.657 3.582 3 8 3s8-1.343 8-3V5M4 12c0 1.657 3.582 3 8 3s8-1.343 8-3" />
                                        </svg>
                                        @break
                                    @default
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <circle cx="6" cy="6" r="2.5" />
                                            <circle cx="18" cy="8" r="2.5" />
                                            <circle cx="6" cy="18" r="2.5" />
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 8.5v7m2.5-9.5H13a5 5 0 015 5" />
                                        </svg>
                                @endswitch
                            </div>

                            <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-1 rounded-full border {{ $style['badge'] }}">
                                <svg class="w-2.5 h-2.5" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2l2.4 7.2H22l-6 4.4 2.3 7.2L12 16.4l-6.3 4.4L8 13.6 2 9.2h7.6L12 2z" />
                                </svg>
                                <span>{{ $skill['level'] }}</span>
                            </span>
                        </div>

                        <h4 class="text-base font-bold text-slate-800 mt-4">{{ $skill['name'] }}</h4>
                        <p class="text-xs sm:text-sm text-slate-500 mt-1">{{ $skill['note'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Container Soft Skills -->
        <div class="mt-7 bg-gradient-to-br from-white via-pink-50/25 to-emerald-50/45 rounded-3xl border border-violet-200/90 shadow-sm p-6 sm:p-8">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 pb-4 mb-6 border-b border-violet-100">
                <div class="flex items-center gap-3">
                    <span class="w-10 h-10 rounded-2xl bg-violet-50 border border-violet-200 text-violet-500 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
                        </svg>
                    </span>
                    <div>
                        <h3 class="text-base font-bold text-slate-800">Soft Skills</h3>
                        <p class="text-xs text-slate-500">Kebiasaan saat belajar &amp; bekerja dalam tim</p>
                    </div>
                </div>
                <span class="self-start sm:self-auto inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                    </svg>
                    <span>Sikap Kerja</span>
                </span>
            </div>

            <div class="flex flex-wrap justify-center gap-3.5">
                @foreach($softSkills as $skill)
                    <div class="w-full sm:w-[calc(50%-0.5rem)] lg:w-[calc(33.333%-0.65rem)] bg-white/90 hover:bg-white rounded-2xl px-4 py-4 border border-violet-200/80 flex items-start gap-3 shadow-2xs hover:border-pink-300 hover:shadow-sm transition">
                        <div class="w-9 h-9 rounded-xl bg-pink-50 border border-pink-200 text-pink-500 flex items-center justify-center shrink-0">
                            @switch($skill['icon'])
                                @case('lightbulb')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                    </svg>
                                    @break
                                @case('users')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    @break
                                @case('chat')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                                    </svg>
                                    @break
                                @case('clock')
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    @break
                                @default
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                                    </svg>
                            @endswitch
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-slate-800">{{ $skill['name'] }}</p>
                            <p class="text-xs text-slate-500 mt-0.5 leading-snug">{{ $skill['note'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS SECTION -->
<section id="projects" class="max-w-5xl mx-auto px-6 py-16 md:py-20 scroll-mt-16">
    <div class="text-center max-w-2xl mx-auto">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 border border-amber-200 text-amber-700 font-semibold text-xs uppercase tracking-wider">
            <svg class="w-3.5 h-3.5 text-amber-500" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 2l2.4 7.2H22l-6 4.4 2.3 7.2L12 16.4l-6.3 4.4L8 13.6 2 9.2h7.6L12 2z" />
            </svg>
            <span>Portofolio</span>
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 mt-3">Proyek Pilihan</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-2">
            Beberapa hasil karya dan tugas praktik selama belajar di jurusan RPL.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-7 mt-10">
        @foreach($projects as $project)
            <article class="group bg-white rounded-3xl overflow-hidden shadow-sm border border-pink-200/90 hover:shadow-md hover:border-pink-300 transition duration-200 flex flex-col">
                <div class="relative overflow-hidden border-b border-pink-100 bg-rose-50/40">
                    <img
                        src="{{ asset($project['image']) }}"
                        alt="{{ $project['title'] }}"
                        decoding="async"
                        class="w-full h-52 object-cover group-hover:scale-103 transition duration-300"
                    >
                    <span class="absolute top-3 left-3 inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white/95 border border-pink-200 text-[11px] font-bold text-pink-600 shadow-xs">
                        <svg class="w-3 h-3 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2l1.8 5.4L19 9.2l-5.2 1.8L12 16.4l-1.8-5.4L5 9.2l5.2-1.8L12 2z" />
                        </svg>
                        <span>Proyek {{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                    </span>
                </div>

                <div class="p-6 flex-1 flex flex-col">
                    <h3 class="text-lg sm:text-xl font-bold text-slate-800">{{ $project['title'] }}</h3>
                    <p class="text-slate-600 text-sm mt-2 flex-1 leading-relaxed">{{ $project['desc'] }}</p>

                    <div class="flex flex-wrap gap-2 mt-4">
                        @foreach($project['tech'] as $tech)
                            <span class="text-xs font-semibold px-2.5 py-1 bg-pink-50/80 border border-pink-200/80 text-pink-700 rounded-lg">{{ $tech }}</span>
                        @endforeach
                    </div>

                    <div class="mt-5 pt-4 border-t border-pink-100">
                        <a
                            href="{{ $project['link'] }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex items-center gap-1.5 text-pink-600 font-semibold text-sm hover:text-pink-700 transition group/link"
                        >
                            <span>Lihat Repository</span>
                            <svg class="w-4 h-4 group-hover/link:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </a>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</section>

<!-- CONTACT SECTION -->
<section id="contact" class="max-w-4xl mx-auto px-6 py-8 scroll-mt-16">
    <div class="bg-gradient-to-br from-pink-50/80 via-white to-violet-50/80 rounded-3xl border border-pink-200 shadow-sm p-8 sm:p-10 text-center">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white border border-pink-200 text-pink-600 font-semibold text-xs uppercase tracking-wider">
            <svg class="w-3.5 h-3.5 text-pink-400" fill="currentColor" viewBox="0 0 24 24">
                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z" />
            </svg>
            <span>Kontak</span>
        </span>
        <h2 class="text-2xl sm:text-3xl font-bold text-slate-800 mt-3">Tertarik Bekerja Sama?</h2>
        <p class="text-slate-600 text-sm sm:text-base mt-3 max-w-xl mx-auto">
            Terbuka untuk kesempatan PKL/Magang, proyek kolaborasi, atau diskusi seputar web development.
        </p>

        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a
                href="mailto:{{ $profile['email'] }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-pink-500 text-white text-sm font-semibold rounded-xl shadow-xs hover:bg-pink-600 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span>Kirim Email</span>
            </a>

            <button
                id="copy-email-btn"
                type="button"
                data-email="{{ $profile['email'] }}"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-pink-200 text-pink-700 text-sm font-semibold rounded-xl hover:bg-pink-50 transition cursor-pointer"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z" />
                </svg>
                <span id="copy-email-label">Salin Email</span>
            </button>

            <a
                href="{{ $profile['instagram'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-pink-200 text-pink-700 text-sm font-semibold rounded-xl hover:bg-pink-50 transition"
            >
                <svg class="w-4 h-4 text-pink-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="3" y="3" width="18" height="18" rx="5" />
                    <circle cx="12" cy="12" r="4" />
                    <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
                </svg>
                <span>Instagram</span>
            </a>

            <a
                href="{{ $profile['github'] }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-2 px-5 py-2.5 bg-white border border-violet-200 text-violet-700 text-sm font-semibold rounded-xl hover:bg-violet-50 transition"
            >
                <svg class="w-4 h-4 text-violet-500" fill="currentColor" viewBox="0 0 24 24">
                    <path fill-rule="evenodd" clip-rule="evenodd" d="M12 2C6.477 2 2 6.484 2 12.017c0 4.425 2.865 8.18 6.839 9.504.5.092.682-.217.682-.483 0-.237-.008-.868-.013-1.703-2.782.605-3.369-1.343-3.369-1.343-.454-1.158-1.11-1.466-1.11-1.466-.908-.62.069-.608.069-.608 1.003.07 1.53 1.032 1.53 1.032.892 1.53 2.341 1.088 2.91.832.092-.647.35-1.088.636-1.338-2.22-.253-4.555-1.113-4.555-4.951 0-1.093.39-1.988 1.029-2.688-.103-.253-.446-1.272.098-2.65 0 0 .84-.27 2.75 1.026A9.564 9.564 0 0112 6.844c.85.004 1.705.115 2.504.337 1.909-1.296 2.747-1.027 2.747-1.027.546 1.379.202 2.398.1 2.651.64.7 1.028 1.595 1.028 2.688 0 3.848-2.339 4.695-4.566 4.943.359.309.678.92.678 1.855 0 1.338-.012 2.419-.012 2.747 0 .268.18.58.688.482A10.019 10.019 0 0022 12.017C22 6.484 17.522 2 12 2z" />
                </svg>
                <span>GitHub</span>
            </a>
        </div>
    </div>
</section>
@endsection
