<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Couplepreneur CMS — Admin Panel</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            teal: '#2A9D8F',
                            tealDark: '#238276',
                            tealSoft: '#EAF7F4',
                            coral: '#E76F51',
                            coralSoft: '#FFF4EE',
                            peach: '#FFE5D9',
                            dark: '#264653',
                            bg: '#F5EFE6',
                            card: '#FAF7F2',
                            border: '#EBE4D8',
                            muted: '#64748B',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        body {
            background-color: #F5EFE6;
            color: #2C3E50;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Custom subtle scrollbar */
        ::-webkit-scrollbar {
            width: 6px;
            height: 6px;
        }

        ::-webkit-scrollbar-track {
            background: #F5EFE6;
        }

        ::-webkit-scrollbar-thumb {
            background: #D5C9B8;
            border-radius: 9999px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #2A9D8F;
        }
    </style>
</head>

<body class="min-h-screen antialiased flex flex-col lg:flex-row">

    <!-- ========================================================
         MOBILE HEADER
    ======================================================== -->
    <header class="lg:hidden bg-[#FAF7F2] border-b border-[#EBE4D8] px-4 py-3.5 flex items-center justify-between sticky top-0 z-30">
        <div class="flex items-center gap-2.5">
            <div class="w-9 h-9 rounded-xl bg-gradient-to-br from-[#FFE5D9] via-[#FAF7F2] to-[#D8F3DC] border border-[#EBE4D8] flex items-center justify-center text-lg shadow-2xs">
                🔑
            </div>
            <div>
                <span class="font-extrabold text-[#2A9D8F] text-base tracking-tight block leading-none">Couplepreneur</span>
                <span class="text-[10px] font-semibold tracking-widest text-[#64748B] uppercase">CMS Admin</span>
            </div>
        </div>
        <button onclick="toggleMobileSidebar()" class="p-2 rounded-xl bg-[#F5EFE6] text-[#264653] border border-[#EBE4D8]">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </header>

    <!-- ========================================================
         SIDEBAR NAVIGATION (Terinspirasi Panel Kiri Login)
    ======================================================== -->
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 w-72 bg-[#FAF7F2] border-r border-[#EBE4D8] flex flex-col justify-between transform -translate-x-full lg:translate-x-0 lg:sticky lg:top-8 lg:max-h-[calc(100vh-4rem)] lg:overflow-y-auto transition-transform duration-200 ease-in-out">
        <div>
            <!-- Brand Header dengan sentuhan gradient lembut seperti halaman login -->
            <div class="p-6 m-4 rounded-2xl bg-gradient-to-br from-[#FFE5D9]/80 via-[#FAF7F2] to-[#D8F3DC]/80 border border-[#EBE4D8]">
                <div class="flex items-center gap-3">
                    <div class="w-11 h-11 rounded-2xl bg-white shadow-xs border border-[#EBE4D8] flex items-center justify-center text-xl">
                        🛡️
                    </div>
                    <div>
                        <h1 class="font-extrabold text-lg text-[#2A9D8F] tracking-tight leading-tight">
                            Couplepreneur
                        </h1>
                        <p class="text-[10px] font-bold tracking-widest text-[#64748B] uppercase">
                            Content Management
                        </p>
                    </div>
                </div>
            </div>

            <!-- Menu Navigasi -->
            <nav class="px-4 space-y-1.5 mt-2">
                <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-[#94A3B8] mb-2">
                    Menu Utama
                </p>

                <button onclick="switchTab('dashboard')" id="nav-dashboard"
                    class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold transition-all cursor-pointer bg-[#2A9D8F] text-white shadow-xs">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </button>

                <button onclick="switchTab('content')" id="nav-content"
                    class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-[#5C6B73] hover:bg-[#F5EFE6] hover:text-[#264653] transition-all cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span>Manajemen Konten</span>
                </button>

                <button onclick="switchTab('result')" id="nav-result"
                    class="nav-item w-full flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-semibold text-[#5C6B73] hover:bg-[#F5EFE6] hover:text-[#264653] transition-all cursor-pointer">
                    <!-- Ikon Clipboard Hasil / Analitik -->
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <span>Hasil Asesment</span>
                </button>

                <div class="pt-4 pb-1">
                    <p class="px-3 text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                        Master Data Asesmen
                    </p>
                </div>

                <button onclick="switchTab('business_types')" id="nav-business_types"
                    class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-semibold text-[#5C6B73] hover:bg-[#F5EFE6] hover:text-[#264653] transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        <span>Business Type</span>
                    </div>
                    <span id="badge-bt-count" class="text-[11px] px-2 py-0.5 rounded-full bg-[#EBE4D8] text-[#264653] font-bold">4</span>
                </button>

                <button onclick="switchTab('category_questions')" id="nav-category_questions"
                    class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-semibold text-[#5C6B73] hover:bg-[#F5EFE6] hover:text-[#264653] transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        <span>Category Question</span>
                    </div>
                    <span id="badge-cat-count" class="text-[11px] px-2 py-0.5 rounded-full bg-[#EBE4D8] text-[#264653] font-bold">6</span>
                </button>

                <button onclick="switchTab('questions')" id="nav-questions"
                    class="nav-item w-full flex items-center justify-between px-4 py-3 rounded-2xl text-sm font-semibold text-[#5C6B73] hover:bg-[#F5EFE6] hover:text-[#264653] transition-all cursor-pointer">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>Question</span>
                    </div>
                    <span id="badge-q-count" class="text-[11px] px-2 py-0.5 rounded-full bg-[#EBE4D8] text-[#264653] font-bold">12</span>
                </button>
            </nav>
        </div>

        <!-- Bottom Admin Profile & Logout -->
        <div class="p-4 border-t border-[#EBE4D8] space-y-2">
            <a href="{{ route('home') }}" target="_blank"
                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-[#F5EFE6] hover:bg-[#EBE4D8] text-[#264653] text-xs font-semibold transition-colors">
                <span>🌐</span>
                <span>Lihat Halaman Publik</span>
            </a>

            <div class="flex items-center justify-between p-2.5 rounded-2xl bg-white border border-[#EBE4D8]">
                <div class="flex items-center gap-2.5 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-[#FFE5D9] text-[#E76F51] font-extrabold text-xs flex items-center justify-center shrink-0">
                        {{ substr(auth()->user()->name ?? 'AD', 0, 2) }}
                    </div>
                    <div class="truncate">
                        <p class="text-xs font-bold text-[#264653] truncate">{{ auth()->user()->name ?? 'Admin Mamina' }}</p>
                        <p class="text-[11px] text-[#94A3B8] truncate">{{ auth()->user()->email ?? 'admin@mamina.id' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" title="Keluar"
                        class="p-2 rounded-xl text-[#94A3B8] hover:text-[#E76F51] hover:bg-[#FFF4EE] transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                        </svg>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Backdrop Mobile -->
    <div id="sidebar-backdrop" onclick="toggleMobileSidebar()" class="fixed inset-0 bg-black/30 z-30 hidden lg:hidden"></div>

    <!-- ========================================================
         MAIN CONTENT AREA
    ======================================================== -->
    <main class="flex-1 min-w-0 p-4 md:p-8 lg:p-10 max-w-7xl mx-auto w-full">

        <!-- Toast Notification -->
        <div id="toast" class="fixed bottom-5 right-5 z-50 hidden items-center gap-3 px-5 py-3.5 rounded-2xl bg-[#264653] text-white text-sm font-semibold shadow-lg transition-all">
            <span id="toast-icon">✅</span>
            <span id="toast-message">Perubahan berhasil disimpan!</span>
        </div>

        <!-- ========================================================
             TAB 1: DASHBOARD OVERVIEW (TAMPILAN AWAL CMS)
        ======================================================== -->
        <section id="tab-dashboard" class="space-y-8">
            <!-- Top Welcome Banner -->
            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6 relative overflow-hidden">
                <div class="relative z-10">
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-[#FFE5D9] text-[#E76F51] mb-3">
                        Panel Admin - Mamina Academy
                    </div>
                    <h2 class="text-2xl md:text-3xl font-extrabold text-[#264653] tracking-tight">
                        Selamat Datang Kembali, <span class="text-[#2A9D8F]">{{ auth()->user()->name ?? 'Admin' }}!</span>
                    </h2>
                    <p class="text-sm text-[#64748B] mt-1 max-w-xl">
                        Pantau ringkasan data asesmen Couplepreneur Matrix dan kelola pertanyaan maupun konten halaman depan dengan mudah.
                    </p>
                </div>

                <div class="flex flex-wrap gap-3 relative z-10">
                    <button onclick="switchTab('questions'); openModal('question')"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                        <span>+ Tambah Pertanyaan</span>
                    </button>
                    <button onclick="switchTab('content')"
                        class="inline-flex items-center gap-2 px-5 py-3 rounded-full bg-white hover:bg-[#F5EFE6] text-[#264653] border border-[#EBE4D8] text-sm font-semibold transition-all cursor-pointer">
                        <span>Edit Konten Landing</span>
                    </button>
                </div>
            </div>

            <!-- 4 Stat Cards -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                <div class="bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-11 h-11 rounded-2xl bg-[#EAF7F4] text-[#2A9D8F] flex items-center justify-center"> <i class="fas fa-users text-lg"></i> </span>
                        <span class="text-xs font-bold text-[#2A9D8F] bg-[#EAF7F4] px-2.5 py-1 rounded-full">Total Responden</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Total Responden</p>
                    <h3 class="text-3xl font-extrabold text-[#264653] mt-1">{{ $totalAssessments ?? 0 }}</h3>
                </div>

                <div class="bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-11 h-11 rounded-2xl bg-[#FFF4EE] text-[#E76F51] flex items-center justify-center text-xl"><i class="fas fa-tags text-lg"></i></span>
                        <span class="text-xs font-bold text-[#E76F51] bg-[#FFF4EE] px-2.5 py-1 rounded-full">Aktif</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Business Type</p>
                    <h3 id="stat-bt" class="text-3xl font-extrabold text-[#264653] mt-1">{{ count($businessTypes ?? []) }}</h3>
                </div>

                <div class="bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-11 h-11 rounded-2xl bg-[#EAF7F4] text-[#2A9D8F] flex items-center justify-center text-xl">🗂️</span>
                        <span class="text-xs font-bold text-[#64748B] bg-[#EBE4D8] px-2.5 py-1 rounded-full">Dimensi</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Category Question</p>
                    <h3 id="stat-cat" class="text-3xl font-extrabold text-[#264653] mt-1">{{ count($categoryQuestions ?? []) }}</h3>
                </div>

                <div class="bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <div class="flex items-center justify-between mb-4">
                        <span class="w-11 h-11 rounded-2xl bg-[#FFF4EE] text-[#E76F51] flex items-center justify-center text-xl"><i class="fas fa-circle-question text-lg"></i></span>
                        <span class="text-xs font-bold text-[#2A9D8F] bg-[#EAF7F4] px-2.5 py-1 rounded-full">Skala 1–5</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-[#64748B]">Total Question</p>
                    <h3 id="stat-q" class="text-3xl font-extrabold text-[#264653] mt-1">{{ count($questions ?? []) }}</h3>
                </div>
            </div>

            <!-- Distribusi Profil & Responden Terbaru -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                <!-- Distribusi Profil Pasangan -->
                <div class="lg:col-span-5 bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <h3 class="text-lg font-bold text-[#264653] mb-1">Distribusi Profil Hasil</h3>
                    <p class="text-xs text-[#64748B] mb-5">Persentase tipe pasangan dari seluruh asesmen masuk</p>

                    <div class="space-y-4">
                        @php
                        $badgeColors = [
                        'Power Couple' => '#2A9D8F',
                        'Skill Master' => '#E76F51',
                        'Growing Couple' => '#264653',
                        'Businessman Tanpa Produk' => '#94A3B8',
                        'Dreamer Couple' => '#F4A261',
                        'Builder Couple' => '#3D5A80'
                        ];
                        @endphp
                        @forelse($profileStats ?? [] as $p)
                        <div>
                            <div class="flex justify-between text-xs font-bold mb-1.5">
                                <span class="text-[#264653]">{{ $p['name'] }}</span>
                                <span style="color: {{ $badgeColors[$p['name']] ?? '#2A9D8F' }}">{{ $p['percent'] }}% ({{ $p['count'] }})</span>
                            </div>
                            <div class="w-full bg-[#EBE4D8] rounded-full h-2.5">
                                <div class="h-2.5 rounded-full" style="width: {{ $p['percent'] }}%; background-color: {{ $badgeColors[$p['name']] ?? '#2A9D8F' }}"></div>
                            </div>
                        </div>
                        @empty
                        <p class="text-xs text-[#94A3B8] italic">Belum ada data distribusi profil.</p>
                        @endforelse
                    </div>
                </div>

                <!-- Tabel Responden Terbaru -->
                <div class="lg:col-span-7 bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-2xs">
                    <div class="flex items-center justify-between mb-5">
                        <div>
                            <h3 class="text-lg font-bold text-[#264653]">Asesmen Terbaru</h3>
                            <p class="text-xs text-[#64748B]">Pasangan yang baru menyelesaikan kuesioner</p>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-[#EBE4D8] text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                                    <th class="pb-3">Bisnis & Pasangan</th>
                                    <th class="pb-3">Skor Istri / Suami</th>
                                    <th class="pb-3">Profil Hasil</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#EBE4D8] text-sm">
                                @forelse($recentAssessments ?? [] as $res)
                                <tr>
                                    <td class="py-3.5">
                                        <p class="font-bold text-[#264653]">{{ $res->business_name }}</p>
                                        <p class="text-xs text-[#64748B]">
                                            {{ $res->wife_name }} & {{ $res->husband_name }} · {{ $res->phone }}
                                        </p>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-[#FFF4EE] text-[#E76F51]">
                                            👩 {{ $res->wife_score }}%
                                        </span>
                                        <span class="text-xs font-bold px-2 py-0.5 rounded-md bg-[#EAF7F4] text-[#2A9D8F]">
                                            👨 {{ $res->husband_score }}%
                                        </span>
                                    </td>
                                    <td class="py-3.5">
                                        <span class="text-xs font-bold px-3 py-1 rounded-full bg-[#EAF7F4] text-[#2A9D8F]">
                                            {{ $res->categoryResult->category_name ?? '-' }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="py-6 text-center text-xs text-[#94A3B8] italic">
                                        Belum ada responden yang menyelesaikan asesmen.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- ========================================================
             TAB 2: MANAJEMEN KONTEN (LANDING & DESKRIPSI HASIL)
        ======================================================== -->
        <section id="tab-content" class="hidden space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#264653]">Manajemen Konten</h2>
                    <p class="text-sm text-[#64748B]">Atur teks tampilan awal (Hero), kartu peran, dan deskripsi hasil asesmen</p>
                </div>
                <button onclick="saveContentCMS()"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                    <span>💾 Simpan Semua Perubahan</span>
                </button>
            </div>

            <!-- Section Landing Hero -->
            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-2xs space-y-5">
                <div class="flex items-center gap-2.5 border-b border-[#EBE4D8] pb-4">
                    <span class="text-xl">🏠</span>
                    <h3 class="text-lg font-bold text-[#264653]">Konten Halaman Awal (Step 1: Landing Hero)</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Teks Badge Atas</label>
                        <input type="text" id="cms_badge" value="📋 Asesmen Gratis"
                            class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Teks Tombol Mulai</label>
                        <input type="text" id="cms_cta" value="Mulai Asesmen"
                            class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm font-medium focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Judul Utama (Heading)</label>
                    <input type="text" id="cms_hero_title" value="Seberapa Siap Kalian sebagai Couplepreneur?"
                        class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm font-semibold focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#64748B] mb-2">Sub-judul / Deskripsi Singkat</label>
                    <textarea id="cms_hero_subtitle" rows="2"
                        class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">Temukan peta peran kalian berdua dalam bisnis baby spa atau praktik bidan — dan tahu persis bagian mana yang perlu diperkuat.</textarea>
                </div>

                <!-- Kartu Peran Suami & Istri -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-3">
                    <div class="p-5 rounded-2xl bg-[#EAF7F4]/60 border border-[#C5ECE4] space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#2A9D8F]">👨‍💼 Kartu Peran Suami</span>
                        <input type="text" value="Bisnis & Sistem"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#C5ECE4] text-sm font-bold text-[#264653]">
                        <textarea rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#C5ECE4] text-xs text-[#5C6B73]">Rencana bisnis&#10;Pembukuan & keuangan&#10;Data & statistik</textarea>
                    </div>

                    <div class="p-5 rounded-2xl bg-[#FFF4EE]/70 border border-[#FCD9C6] space-y-3">
                        <span class="text-xs font-extrabold uppercase tracking-wider text-[#E76F51]">👩‍⚕️ Kartu Peran Istri</span>
                        <input type="text" value="Kapabilitas & Layanan"
                            class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#FCD9C6] text-sm font-bold text-[#264653]">
                        <textarea rows="3" class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-[#FCD9C6] text-xs text-[#5C6B73]">Kompetensi klinis&#10;Desain menu layanan&#10;Riset kebutuhan klien</textarea>
                    </div>
                </div>
            </div>

            <!-- Section Deskripsi 6 Profil Hasil -->
            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-2xs space-y-5">
                <div class="flex items-center gap-2.5 border-b border-[#EBE4D8] pb-4">
                    <span class="text-xl">🏆</span>
                    <h3 class="text-lg font-bold text-[#264653]">Konten Karakteristik Profil Hasil (Step 4)</h3>
                </div>

                <div id="cms-profiles-grid" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <!-- Di-render otomatis lewat JS -->
                </div>
            </div>
        </section>

        <!-- ========================================================
             TAB 2: Hasil asesmen
        ======================================================== -->

        <section id="tab-result" class="hidden space-y-6">
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#264653]">Hasil Asesment User</h2>
                    <p class="text-sm text-[#64748B]">Cek hasil asesment setiap user</p>
                </div>

                <form method="GET" action="{{ route('dashboard') }}"
                    class="flex flex-wrap items-center gap-2.5 bg-[#FAF7F2] p-2 rounded-2xl border border-[#EBE4D8] shadow-2xs">
                    <input type="hidden" name="tab" value="result">

                    <!-- Filter Profil Hasil -->
                    <div class="relative">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#2A9D8F]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                            </svg>
                        </span>
                        <select
                            name="result_id"
                            onchange="this.form.submit()"
                            class="appearance-none pl-10 pr-9 py-2.5 rounded-xl text-xs font-bold transition-all cursor-pointer focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/30 {{ request()->filled('result_id') ? 'bg-[#EAF7F4] border border-[#2A9D8F] text-[#264653]' : 'bg-white border border-[#E0D7C8] text-[#264653] hover:border-[#2A9D8F]/60' }}">
                            <option value="">Semua Profil Hasil</option>
                            @foreach($categoryResults ?? [] as $cr)
                            <option value="{{ $cr->id }}" {{ request('result_id') == $cr->id ? 'selected' : '' }}>
                                {{ $cr->category_name }}
                            </option>
                            @endforeach
                        </select>
                        <span class="pointer-events-none absolute right-3 top-1/2 -translate-y-1/2 text-[#64748B]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </span>
                    </div>

                    <!-- Input Pencarian -->
                    <div class="relative flex-1 sm:flex-initial">
                        <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-[#94A3B8]">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </span>
                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            placeholder="Cari bisnis, pasangan, WA..."
                            class="w-full sm:w-56 pl-10 pr-4 py-2.5 rounded-xl bg-white border border-[#E0D7C8] text-xs font-medium text-[#2C3E50] placeholder-[#94A3B8] focus:outline-none focus:border-[#2A9D8F] focus:ring-2 focus:ring-[#2A9D8F]/30 transition-all" />
                    </div>

                    <!-- Tombol Cari -->
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-[#2A9D8F] hover:bg-[#238276] text-white text-xs font-bold shadow-xs transition-all cursor-pointer">
                        <span>Cari</span>
                    </button>

                    <!-- Tombol Reset -->
                    @if(request()->filled('search') || request()->filled('result_id'))
                    <a href="{{ route('dashboard', ['tab' => 'result']) }}"
                        class="inline-flex items-center gap-1 px-3.5 py-2.5 rounded-xl bg-[#FFF4EE] hover:bg-[#FFE5D9] border border-[#FCD9C6] text-xs font-bold text-[#E76F51] transition-all">
                        <span>✕</span>
                        <span>Reset</span>
                    </a>
                    @endif
                </form>
            </div>

            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                <!-- Tabel Hasil -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8DFD2] text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                                <th class="py-3.5 px-3">No</th>
                                <th class="py-3.5 px-4">Bisnis & Pasangan</th>
                                <th class="py-3.5 px-4">Skor Istri</th>
                                <th class="py-3.5 px-4">Skor Suami</th>
                                <th class="py-3.5 px-4">Profil Bisnis</th>
                                <th class="py-3.5 px-4">No. WA</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EBE4D8] text-sm">
                            @forelse ($users as $index => $user)
                            @php
                            // Normalisasi nomor HP (08xxx -> 628xxx) untuk link wa.me
                            $cleanPhone = preg_replace('/[^0-9]/', '', $user->phone);
                            if (str_starts_with($cleanPhone, '0')) {
                            $cleanPhone = '62' . substr($cleanPhone, 1);
                            }

                            // Pesan otomatis WhatsApp
                            $profileName = $user->categoryResult->category_name ?? 'Builder Couple';
                            $waMessage = urlencode("Halo Kak {$user->wife_name} & Kak {$user->husband_name} dari *{$user->business_name}*! Terima kasih telah mengisi Couplepreneur Matrix Assessment. Profil kalian adalah *{$profileName}* (Skor Istri: {$user->wife_score}%, Skor Suami: {$user->husband_score}%).");
                            @endphp

                            <tr class="hover:bg-white/60 transition-colors">
                                <!-- 1. Nomor -->
                                <td class="py-4 px-3 font-semibold text-[#64748B]">
                                    {{ $users->firstItem() + $index }}
                                </td>

                                <!-- 2. Bisnis dan Pasangan -->
                                <td class="py-4 px-4">
                                    <div class="font-bold text-[#264653] text-base">
                                        {{ $user->business_name }}
                                    </div>
                                    <div class="text-xs text-[#64748B] mt-0.5">
                                        {{ $user->wife_name }} &amp; {{ $user->husband_name }}
                                    </div>
                                </td>

                                <!-- 3. Skor Istri -->
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#FFF0EA] text-[#E76F51]">
                                        <span>👩</span>
                                        <span>{{ number_format($user->wife_score, 2) }}%</span>
                                    </span>
                                </td>

                                <!-- 4. Skor Suami -->
                                <td class="py-4 px-4">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-[#E6F6F4] text-[#2A9D8F]">
                                        <span>👨</span>
                                        <span>{{ number_format($user->husband_score, 2) }}%</span>
                                    </span>
                                </td>

                                <!-- 5. Profil Bisnis (Jenis Bisnis, Durasi & Hasil) -->
                                <td class="py-4 px-4">
                                    <div class="font-semibold text-[#264653] text-xs">
                                        {{ $user->businessType->business_name ?? $user->businessType->name ?? '-' }}
                                    </div>
                                    <div class="text-[11px] text-[#64748B] mt-0.5">
                                        {{ $user->duration ?? '-' }}
                                    </div>
                                    <span class="inline-block mt-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-[#E6F6F4] text-[#2A9D8F]">
                                        {{ $profileName }}
                                    </span>
                                </td>

                                <!-- 6. No WA -->
                                <td class="py-4 px-4 font-medium text-[#2C3E50] whitespace-nowrap">
                                    {{ $user->phone }}
                                </td>

                                <!-- 7. Button WA -->
                                <td class="py-4 px-4 text-center whitespace-nowrap">
                                    <a
                                        href="https://wa.me/{{ $cleanPhone }}?text={{ $waMessage }}"
                                        target="_blank"
                                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#25D366] hover:bg-[#1EBE5D] text-white text-xs font-semibold shadow-xs transition-all">
                                        <span>📲</span>
                                        <span>Chat WA</span>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-[#64748B] text-sm">
                                    Belum ada data hasil asesmen user.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="mt-6">
                    {{ $users->links() }}
                </div>
            </div>
        </section>

        <!-- ========================================================
             TAB 3: CRUD BUSINESS_TYPES
        ======================================================== -->
        <section id="tab-business_types" class="hidden space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#264653]">Data Business Type</h2>
                    <p class="text-sm text-[#64748B]">Kelola pilihan jenis bisnis pada formulir profil (Step 2)</p>
                </div>
                <button onclick="openModal('business_type')"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                    <span>+ Tambah Business Type</span>
                </button>
            </div>

            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8DFD2] text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                                <th class="py-4 px-6 w-16">NO</th>
                                <th class="py-4 px-6">Nama Jenis Bisnis</th>
                                <th class="py-4 px-6">Keterangan</th>
                                <th class="py-4 px-6 text-right w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-business-types" class="divide-y divide-[#EBE4D8] text-sm">
                            <!-- Injected by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========================================================
             TAB 4: CRUD CATEGORY_QUESTIONS
        ======================================================== -->
        <section id="tab-category_questions" class="hidden space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#264653]">Data Category Question</h2>
                    <p class="text-sm text-[#64748B]">Kelola dimensi penilaian untuk peran Istri maupun Suami</p>
                </div>
                <button onclick="openModal('category_question')"
                    class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                    <span>+ Tambah Category</span>
                </button>
            </div>

            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8DFD2] text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                                <th class="py-4 px-6 w-16">No</th>
                                <th class="py-4 px-6">Nama Kategori</th>
                                <th class="py-4 px-6">Peran</th>
                                <th class="py-4 px-6">Jumlah Soal</th>
                                <th class="py-4 px-6 text-right w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-category-questions" class="divide-y divide-[#EBE4D8] text-sm">
                            <!-- Injected by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- ========================================================
             TAB 5: CRUD QUESTIONS
        ======================================================== -->
        <section id="tab-questions" class="hidden space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-extrabold text-[#264653]">Data Question</h2>
                    <p class="text-sm text-[#64748B]">Kelola daftar pernyataan kuesioner berdasarkan kategori</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <select id="filter-question-cat" onchange="renderQuestionsTable()"
                        class="px-4 py-2.5 rounded-full bg-[#FAF7F2] border border-[#EBE4D8] text-xs font-semibold text-[#264653] focus:outline-none">
                        <option value="all">Semua Kategori</option>
                    </select>

                    <button onclick="openModal('question')"
                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-sm font-semibold shadow-xs transition-all cursor-pointer">
                        <span>+ Tambah Question</span>
                    </button>
                </div>
            </div>

            <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-[#E8DFD2] text-[11px] font-bold uppercase tracking-wider text-[#94A3B8]">
                                <th class="py-4 px-6 w-16">No</th>
                                <th class="py-4 px-6 w-56">Kategori & Peran</th>
                                <th class="py-4 px-6">Pertanyaan</th>
                                <th class="py-4 px-6 text-right w-40">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="table-questions" class="divide-y divide-[#EBE4D8] text-sm">
                            <!-- Injected by JS -->
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

    </main>

    <!-- ========================================================
         UNIVERSAL CRUD MODAL
    ======================================================== -->
    <div id="crud-modal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/40 backdrop-blur-2xs">
        <div class="bg-[#FAF7F2] rounded-3xl border border-[#EBE4D8] shadow-xl w-full max-w-lg overflow-hidden animate-fadeIn">
            <div class="px-6 py-5 border-b border-[#EBE4D8] flex items-center justify-between bg-gradient-to-r from-[#FFE5D9]/50 to-[#EAF7F4]/50">
                <h3 id="modal-title" class="text-lg font-extrabold text-[#264653]">Tambah Data</h3>
                <button onclick="closeModal()" class="p-1.5 rounded-full hover:bg-white text-[#64748B] cursor-pointer">✕</button>
            </div>

            <form id="modal-form" onsubmit="event.preventDefault(); saveModalData();" class="p-6 space-y-5">
                <input type="hidden" id="modal-entity">
                <input type="hidden" id="modal-id">

                <!-- Dynamic Fields Container -->
                <div id="modal-fields" class="space-y-4"></div>

                <div class="flex items-center justify-end gap-3 pt-4 border-t border-[#EBE4D8]">
                    <button type="button" onclick="closeModal()"
                        class="px-5 py-2.5 rounded-full border border-[#CBD5E1] text-xs font-semibold text-[#64748B] hover:bg-white cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="px-6 py-2.5 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white text-xs font-semibold shadow-xs cursor-pointer">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ========================================================
         JAVASCRIPT LOGIC
    ======================================================== -->
    <script>
        // Data dari Controller Laravel
        let businessTypes = @json($businessTypes ?? []);
        let categoryQuestions = @json($categoryQuestions ?? []);
        let questions = @json($questions ?? []);

        let profileDescriptions = [{
                name: 'Power Couple',
                desc: 'Kalian berdua memiliki sinergi yang sangat kuat! Layanan dan kapabilitas klinis sangat prima, diimbangi oleh sistem dan tata kelola bisnis yang mapan.'
            },
            {
                name: 'Skill Master',
                desc: 'Kualitas layanan dan kepuasan pasien sangat tinggi, namun pondasi bisnis, pencatatan keuangan, dan strategi marketing masih perlu distandarisasi.'
            },
            {
                name: 'Businessman Tanpa Produk',
                desc: 'Visi bisnis, rencana omzet, dan pembukuan sangat rapi! Namun inovasi menu layanan dan standarisasi klinis perlu segera ditingkatkan.'
            },
            {
                name: 'Dreamer Couple',
                desc: 'Kalian memiliki antusiasme besar dalam membangun usaha bersama, namun baik layanan klinis maupun sistem bisnis memerlukan pendampingan intensif.'
            },
            {
                name: 'Growing Couple',
                desc: 'Pertumbuhan bisnis kalian sangat positif! Fondasi sudah terbentuk dengan baik dan tinggal merapikan beberapa dimensi kunci.'
            },
            {
                name: 'Builder Couple',
                desc: 'Kalian sedang dalam fase membangun pilar-pilar penting dalam bisnis. Pastikan pembagian peran antara suami dan istri semakin diperjelas.'
            },
        ];


        function getCategoryRole(cat) {
            return cat.role || 'wife';
        }


        // Navigasi Tab
        function switchTab(tabName) {
            // Simpan posisi tab terakhir ke localStorage browser
            localStorage.setItem('activeAdminTab', tabName);

            // Bersihkan parameter ?search / ?page di URL jika pindah dari tab 'result'
            if (tabName !== 'result' && window.location.search) {
                window.history.replaceState({}, '', window.location.pathname);
            }

            const tabs = ['dashboard', 'content', 'result', 'business_types', 'category_questions', 'questions'];
            tabs.forEach(t => {
                const tabEl = document.getElementById(`tab-${t}`);
                if (tabEl) tabEl.classList.toggle('hidden', t !== tabName);

                const navBtn = document.getElementById(`nav-${t}`);
                if (!navBtn) return;

                if (t === tabName) {
                    navBtn.classList.remove('text-[#5C6B73]', 'hover:bg-[#F5EFE6]', 'hover:text-[#264653]');
                    navBtn.classList.add('bg-[#2A9D8F]', 'text-white', 'shadow-xs');
                } else {
                    navBtn.classList.remove('bg-[#2A9D8F]', 'text-white', 'shadow-xs');
                    navBtn.classList.add('text-[#5C6B73]', 'hover:bg-[#F5EFE6]', 'hover:text-[#264653]');
                }
            });

            if (window.innerWidth < 1024) {
                document.getElementById('sidebar').classList.add('-translate-x-full');
                document.getElementById('sidebar-backdrop').classList.add('hidden');
            }
        }

        function toggleMobileSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.toggle('hidden');
        }

        function showToast(msg) {
            const toast = document.getElementById('toast');
            document.getElementById('toast-message').innerText = msg;
            toast.classList.remove('hidden');
            toast.classList.add('flex');
            setTimeout(() => {
                toast.classList.add('hidden');
                toast.classList.remove('flex');
            }, 3000);
        }

        // Update Counters
        function syncCounters() {
            document.getElementById('badge-bt-count').innerText = businessTypes.length;
            document.getElementById('badge-cat-count').innerText = categoryQuestions.length;
            document.getElementById('badge-q-count').innerText = questions.length;

            const statBt = document.getElementById('stat-bt');
            if (statBt) statBt.innerText = businessTypes.length;
            const statCat = document.getElementById('stat-cat');
            if (statCat) statCat.innerText = categoryQuestions.length;
            const statQ = document.getElementById('stat-q');
            if (statQ) statQ.innerText = questions.length;
        }

        // Render Konten Profil Hasil
        function renderProfilesCMS() {
            const grid = document.getElementById('cms-profiles-grid');
            if (!grid) return;
            grid.innerHTML = profileDescriptions.map((p, idx) => `
                <div class="p-4 rounded-2xl bg-white border border-[#EBE4D8] space-y-2">
                    <label class="block text-xs font-extrabold text-[#264653]">${p.name}</label>
                    <textarea onchange="profileDescriptions[${idx}].desc = this.value" rows="3"
                        class="w-full px-3.5 py-2.5 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-xs text-[#5C6B73] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">${p.desc}</textarea>
                </div>
            `).join('');
        }

        function saveContentCMS() {
            showToast('Konten halaman depan & deskripsi hasil berhasil disimpan!');
        }

        // Render Tabel Business Types
        function renderBusinessTypesTable() {
            const tbody = document.getElementById('table-business-types');
            if (!tbody) return;
            tbody.innerHTML = businessTypes.map(item => `
                <tr class="hover:bg-[#F5EFE6]/40 transition-colors">
                    <td class="py-4 px-6 font-bold text-[#94A3B8]">#${item.id}</td>
                    <td class="py-4 px-6 font-bold text-[#264653]">${item.business_name}</td>
                    <td class="py-4 px-6 text-xs text-[#64748B]">Opsi Asesmen</td>
                    <td class="py-4 px-6 text-right space-x-1.5">
                        <button onclick="openModal('business_type', ${item.id})"
                            class="px-3 py-1.5 rounded-xl bg-[#EAF7F4] text-[#2A9D8F] hover:bg-[#2A9D8F] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                            Edit
                        </button>
                        <button onclick="deleteItem('business_type', ${item.id})"
                            class="px-3 py-1.5 rounded-xl bg-[#FFF4EE] text-[#E76F51] hover:bg-[#E76F51] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                            Hapus
                        </button>
                    </td>
                </tr>
            `).join('');
            syncCounters();
        }

        // Render Tabel Category Questions
        function renderCategoryQuestionsTable() {
            const tbody = document.getElementById('table-category-questions');
            if (!tbody) return;
            tbody.innerHTML = categoryQuestions.map(cat => {
                const count = questions.filter(q => q.category_id === cat.id).length;
                const isWife = getCategoryRole(cat) === 'wife';
                return `
                    <tr class="hover:bg-[#F5EFE6]/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-[#94A3B8]">#${cat.id}</td>
                        <td class="py-4 px-6 font-bold text-[#264653]">${cat.category_name}</td>
                        <td class="py-4 px-6">
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold ${
                                isWife ? 'bg-[#FFE5D9] text-[#E76F51]' : 'bg-[#D8F3DC] text-[#2D6A4F]'
                            }">
                                ${isWife ? '👩‍⚕️ Istri (Kapabilitas)' : '👨‍💼 Suami (Bisnis)'}
                            </span>
                        </td>
                        <td class="py-4 px-6 text-xs font-semibold text-[#64748B]">${count} Pertanyaan</td>
                        <td class="py-4 px-6 text-right space-x-1.5">
                            <button onclick="openModal('category_question', ${cat.id})"
                                class="px-3 py-1.5 rounded-xl bg-[#EAF7F4] text-[#2A9D8F] hover:bg-[#2A9D8F] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                                Edit
                            </button>
                            <button onclick="deleteItem('category_question', ${cat.id})"
                                class="px-3 py-1.5 rounded-xl bg-[#FFF4EE] text-[#E76F51] hover:bg-[#E76F51] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');

            // Update dropdown filter di tab Question
            const filterSelect = document.getElementById('filter-question-cat');
            if (filterSelect) {
                const currentVal = filterSelect.value;
                filterSelect.innerHTML = `<option value="all">Semua Kategori (${questions.length})</option>` +
                    categoryQuestions.map(c => `<option value="${c.id}">${c.category_name} (${getCategoryRole(c) === 'wife' ? 'Istri' : 'Suami'})</option>`).join('');
                filterSelect.value = currentVal || 'all';
            }

            syncCounters();
        }

        // Render Tabel Questions
        function renderQuestionsTable() {
            const filterSelect = document.getElementById('filter-question-cat');
            const filterCat = filterSelect ? filterSelect.value : 'all';
            const filtered = filterCat === 'all' ?
                questions :
                questions.filter(q => q.category_id === parseInt(filterCat));

            const tbody = document.getElementById('table-questions');
            if (!tbody) return;
            tbody.innerHTML = filtered.map((q, idx) => {
                const cat = categoryQuestions.find(c => c.id === q.category_id) || {
                    category_name: '-',
                    id: q.category_id
                };
                const isWife = getCategoryRole(cat) === 'wife';
                return `
                    <tr class="hover:bg-[#F5EFE6]/40 transition-colors">
                        <td class="py-4 px-6 font-bold text-[#94A3B8]">${idx + 1}</td>
                        <td class="py-4 px-6">
                            <span class="text-[10px] font-extrabold uppercase tracking-wider px-2 py-0.5 rounded-md ${
                                isWife ? 'bg-[#FFE5D9] text-[#E76F51]' : 'bg-[#D8F3DC] text-[#2D6A4F]'
                            }">
                                ${isWife ? 'Istri' : 'Suami'}
                            </span>
                            <p class="text-xs font-bold text-[#264653] mt-1">${cat.category_name}</p>
                        </td>
                        <td class="py-4 px-6 text-sm text-[#2C3E50] leading-relaxed">${q.question}</td>
                        <td class="py-4 px-6 text-right space-x-1.5">
                            <button onclick="openModal('question', ${q.id})"
                                class="px-3 py-1.5 rounded-xl bg-[#EAF7F4] text-[#2A9D8F] hover:bg-[#2A9D8F] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                                Edit
                            </button>
                            <button onclick="deleteItem('question', ${q.id})"
                                class="px-3 py-1.5 rounded-xl bg-[#FFF4EE] text-[#E76F51] hover:bg-[#E76F51] hover:text-white text-xs font-bold transition-colors cursor-pointer">
                                Hapus
                            </button>
                        </td>
                    </tr>
                `;
            }).join('');
            syncCounters();
        }

        // Modal CRUD Handler
        function openModal(entity, id = null) {
            document.getElementById('modal-entity').value = entity;
            document.getElementById('modal-id').value = id || '';
            const fieldsDiv = document.getElementById('modal-fields');
            const titleEl = document.getElementById('modal-title');

            if (entity === 'business_type') {
                const item = id ? businessTypes.find(b => b.id === id) : {
                    business_name: ''
                };
                titleEl.innerText = id ? 'Edit Business Type' : 'Tambah Business Type';
                fieldsDiv.innerHTML = `
                    <div>
                        <label class="block text-xs font-bold text-[#264653] mb-1.5">Nama Jenis Bisnis*</label>
                        <input type="text" id="field_business_name" value="${item ? item.business_name : ''}" required placeholder="cth. Baby Spa & Mom Care"
                            class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                    </div>
                `;
            } else if (entity === 'category_question') {
                const item = id ? categoryQuestions.find(c => c.id === id) : {
                    category_name: '',
                    role: 'wife'
                };
                titleEl.innerText = id ? 'Edit Category Question' : 'Tambah Category Question';
                fieldsDiv.innerHTML = `
        <div>
            <label class="block text-xs font-bold text-[#264653] mb-1.5">Nama Kategori / Dimensi*</label>
            <input type="text" id="field_category_name" value="${item ? item.category_name : ''}" required placeholder="cth. Kompetensi Klinis"
                class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
        </div>
        <div>
            <label class="block text-xs font-bold text-[#264653] mb-1.5">Peran (Suami / Istri)*</label>
            <select id="field_category_role" class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                <option value="wife" ${item && item.role === 'wife' ? 'selected' : ''}>👩‍⚕️ Istri (Kapabilitas & Layanan)</option>
                <option value="husband" ${item && item.role === 'husband' ? 'selected' : ''}>👨‍💼 Suami (Bisnis & Sistem)</option>
            </select>
        </div>
    `;

            } else if (entity === 'question') {
                const item = id ? questions.find(q => q.id === id) : {
                    category_id: categoryQuestions[0]?.id || 1,
                    question: ''
                };
                titleEl.innerText = id ? 'Edit Question' : 'Tambah Question';
                fieldsDiv.innerHTML = `
                    <div>
                        <label class="block text-xs font-bold text-[#264653] mb-1.5">Kategori Pertanyaan*</label>
                        <select id="field_category_id" class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">
                            ${categoryQuestions.map(c => `
                                <option value="${c.id}" ${item && item.category_id === c.id ? 'selected' : ''}>
                                    ${c.category_name} (${getCategoryRole(c) === 'wife' ? 'Istri' : 'Suami'})
                                </option>
                            `).join('')}
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-[#264653] mb-1.5">Teks Pernyataan / Pertanyaan*</label>
                        <textarea id="field_question" rows="4" required placeholder="Tuliskan pernyataan asesmen skala 1–5..."
                            class="w-full px-4 py-3 rounded-xl bg-[#F5EFE6] border border-[#E0D7C8] text-sm focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40">${item ? item.question : ''}</textarea>
                    </div>
                `;
            }

            const modal = document.getElementById('crud-modal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeModal() {
            const modal = document.getElementById('crud-modal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        async function saveModalData() {
            const entity = document.getElementById('modal-entity').value;
            const idVal = document.getElementById('modal-id').value;
            const id = idVal ? parseInt(idVal) : null;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let url = '';
            let method = id ? 'PUT' : 'POST';
            let payload = {};

            if (entity === 'business_type') {
                const name = document.getElementById('field_business_name').value.trim();
                if (!name) return alert('Nama Jenis Bisnis wajib diisi');
                url = id ? `/admin/business-types/${id}` : '/admin/business-types';
                payload = {
                    business_name: name
                };
            } else if (entity === 'category_question') {
                const name = document.getElementById('field_category_name').value.trim();
                const role = document.getElementById('field_category_role').value;
                if (!name) return alert('Nama Kategori wajib diisi');
                url = id ? `/admin/category-questions/${id}` : '/admin/category-questions';
                payload = {
                    category_name: name,
                    role: role
                };
            } else if (entity === 'question') {
                const catId = parseInt(document.getElementById('field_category_id').value);
                const qText = document.getElementById('field_question').value.trim();
                if (!qText) return alert('Teks Pertanyaan wajib diisi');
                url = id ? `/admin/questions/${id}` : '/admin/questions';
                payload = {
                    category_id: catId,
                    question: qText
                };
            }

            try {
                const res = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });
                const result = await res.json();
                if (!res.ok) {
                    throw new Error(result.message || 'Terjadi kesalahan saat menyimpan data');
                }

                if (entity === 'business_type') {
                    if (id) {
                        const idx = businessTypes.findIndex(b => b.id === id);
                        if (idx !== -1) businessTypes[idx] = result.data;
                    } else {
                        businessTypes.push(result.data);
                    }
                    renderBusinessTypesTable();
                } else if (entity === 'category_question') {
                    if (id) {
                        const idx = categoryQuestions.findIndex(c => c.id === id);
                        if (idx !== -1) categoryQuestions[idx] = result.data;
                    } else {
                        categoryQuestions.push(result.data);
                    }
                    renderCategoryQuestionsTable();
                    renderQuestionsTable();
                } else if (entity === 'question') {
                    if (id) {
                        const idx = questions.findIndex(q => q.id === id);
                        if (idx !== -1) questions[idx] = result.data;
                    } else {
                        questions.push(result.data);
                    }
                    renderCategoryQuestionsTable();
                    renderQuestionsTable();
                }

                closeModal();
                showToast(result.message || (id ? 'Data berhasil diperbarui!' : 'Data baru berhasil ditambahkan!'));
            } catch (err) {
                alert(err.message);
            }
        }

        async function deleteItem(entity, id) {
            if (!confirm('Yakin ingin menghapus data ini?')) return;
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            let url = '';
            if (entity === 'business_type') url = `/admin/business-types/${id}`;
            else if (entity === 'category_question') url = `/admin/category-questions/${id}`;
            else if (entity === 'question') url = `/admin/questions/${id}`;

            try {
                const res = await fetch(url, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    }
                });
                const result = await res.json();
                if (!res.ok) {
                    throw new Error(result.message || 'Gagal menghapus data');
                }

                if (entity === 'business_type') {
                    businessTypes = businessTypes.filter(b => b.id !== id);
                    renderBusinessTypesTable();
                } else if (entity === 'category_question') {
                    categoryQuestions = categoryQuestions.filter(c => c.id !== id);
                    questions = questions.filter(q => q.category_id !== id);
                    renderCategoryQuestionsTable();
                    renderQuestionsTable();
                } else if (entity === 'question') {
                    questions = questions.filter(q => q.id !== id);
                    renderCategoryQuestionsTable();
                    renderQuestionsTable();
                }

                showToast(result.message || 'Data berhasil dihapus!');
            } catch (err) {
                alert(err.message);
            }
        }

        // Init Render
        renderProfilesCMS();
        renderBusinessTypesTable();
        renderCategoryQuestionsTable();
        renderQuestionsTable();

        // Pertahankan tab terakhir saat halaman di-refresh / reload
        const urlParams = new URLSearchParams(window.location.search);
        const savedTab = localStorage.getItem('activeAdminTab');

        if (urlParams.get('tab') === 'result' || urlParams.has('search') || urlParams.has('result_id') || urlParams.has('page')) {
            switchTab('result');
        } else if (savedTab && document.getElementById(`tab-${savedTab}`)) {
            switchTab(savedTab);
        } else {
            switchTab('dashboard');
        }
    </script>
</body>

</html>