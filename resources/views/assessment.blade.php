<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Couplepreneur Matrix Assessment</title>

    <link rel="icon" href="/favicon.ico" sizes="any">
    <!-- Google Fonts -->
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
                            coral: '#E76F51',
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
    </style>
</head>

<body class="min-h-screen antialiased">

    <main class="max-w-4xl mx-auto px-4 py-8 md:py-5">

        <!-- ========================================================
             STEP 1: LANDING HERO
        ======================================================== -->
        <section id="step-1" class="flex flex-col items-center text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#EAE2D6] text-[#6B5E4F] mb-6 shadow-xs">
                <span>📋</span> Asesmen Gratis
            </div>

            <!-- Heading -->
            <h1 class="text-3xl md:text-4xl font-extrabold text-[#E76F51] tracking-tight leading-tight max-w-2xl mb-4">
                Seberapa Siap <span class="text-[#2A9D8F]">Kalian</span> sebagai Couplepreneur?
            </h1>

            <p class="text-[#64748B] text-base md:text-lg max-w-2xl mb-5 leading-relaxed">
                Temukan peta peran kalian berdua dalam bisnis baby spa atau praktik bidan dan tahu persis bagian mana yang perlu diperkuat.
            </p>

            <!-- 2 Role Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 w-full max-w-3xl mb-8">
                <!-- Card Suami -->
                <div class="bg-[#FAF7F2] rounded-3xl p-8 border border-[#EBE4D8] shadow-sm text-center flex flex-col items-center hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 rounded-full bg-[#D8F3DC] text-[#2A9D8F] flex items-center justify-center mb-4 text-3xl">
                        <i class="fa-solid fa-user-tie"></i>
                    </div>
                    <span class="text-xs uppercase tracking-widest font-bold text-[#2A9D8F] mb-1">SUAMI</span>
                    <h3 class="text-xl font-bold text-[#264653] mb-6">Bisnis & Sistem</h3>

                    <ul class="space-y-3 text-left w-full max-w-[240px] text-sm text-[#5C6B73]">
                        @foreach ($categories->where('role', 'husband') as $cat)
                            <li class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-[#2A9D8F] shrink-0"></span>
                                <span>{{ $cat->category_name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                <!-- Card Istri -->
                <div class="bg-[#FAF7F2] rounded-3xl p-8 border border-[#EBE4D8] shadow-sm text-center flex flex-col items-center hover:shadow-md transition-shadow">
                    <div class="w-16 h-16 rounded-full bg-[#FFE5D9] text-[#E76F51] flex items-center justify-center mb-4 text-3xl">
                        <i class="fa-solid fa-user-doctor"></i>
                    </div>
                    <span class="text-xs uppercase tracking-widest font-bold text-[#E76F51] mb-1">ISTRI</span>
                    <h3 class="text-xl font-bold text-[#264653] mb-6">Kapabilitas & Layanan</h3>

                    <ul class="space-y-3 text-left w-full max-w-[240px] text-sm text-[#5C6B73]">
                        @foreach ($categories->where('role', 'wife') as $cat)
                            <li class="flex items-center gap-2.5">
                                <span class="w-2 h-2 rounded-full bg-[#E76F51] shrink-0"></span>
                                <span>{{ $cat->category_name }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            <!-- Start Button -->
            <button
                type="button"
                onclick="goToStep(2)"
                class="inline-flex items-center gap-3 px-8 py-4 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white font-semibold text-lg shadow-md hover:shadow-lg transition-all transform hover:-translate-y-0.5 cursor-pointer">
                <span>Mulai Asesmen</span>
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </section>


        <!-- ========================================================
             STEP 2: FORM PROFIL
        ======================================================== -->
        <section id="step-2" class="hidden max-w-2xl mx-auto bg-[#FAF7F2] rounded-3xl p-8 md:p-12 border border-[#EBE4D8] shadow-sm">
            <div class="border-b border-[#E8DFD2] pb-6 mb-8">
                <h2 class="text-2xl md:text-3xl font-extrabold text-[#264653] mb-2">
                    Profil Kalian
                </h2>
                <p class="text-[#64748B] text-sm md:text-base">
                    Isi data berikut agar hasil asesmen bisa dikirimkan ke WhatsApp-mu
                </p>
            </div>

            <!-- Form Profil dengan custom styled validation -->
            <form id="profile-form" novalidate onsubmit="event.preventDefault(); validateAndGoToStep3();" class="space-y-6">
                <!-- Warning Banner jika form belum lengkap -->
                <div id="profile-warning-banner" class="hidden flex items-start gap-3 p-4 rounded-2xl bg-[#FFF4EE] border border-[#FCD9C6] text-[#C8553D] shadow-2xs">
                    <div class="w-8 h-8 rounded-xl bg-[#FFE5D9] text-[#E76F51] flex items-center justify-center shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-[#9E3B26]">Data Profil Belum Lengkap</p>
                        <p id="profile-warning-text" class="text-xs text-[#C8553D] mt-0.5 leading-relaxed">
                            Mohon lengkapi semua kolom yang bertanda wajib (*) sebelum melanjutkan ke pertanyaan.
                        </p>
                    </div>
                </div>

                <!-- Nama Bisnis -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Nama Bisnis*</label>
                    <input
                        type="text"
                        id="input_business_name"
                        oninput="clearProfileError('business_name')"
                        placeholder="cth. Mamina Baby Spa & Care"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] placeholder-[#A0988A] transition-colors" />
                    <p id="err_business_name" class="hidden flex items-center gap-1.5 text-[#E76F51] font-semibold text-xs mt-1.5">
                        <span>⚠</span><span>Nama Bisnis wajib diisi</span>
                    </p>
                </div>

                <!-- Nama Istri -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Nama Istri*</label>
                    <input
                        type="text"
                        id="input_wife_name"
                        oninput="clearProfileError('wife_name')"
                        placeholder="cth. Bdn. Sarah Amanda, S.Tr.Keb"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] placeholder-[#A0988A] transition-colors" />
                    <p id="err_wife_name" class="hidden flex items-center gap-1.5 text-[#E76F51] font-semibold text-xs mt-1.5">
                        <span>⚠</span><span>Nama Istri wajib diisi</span>
                    </p>
                </div>

                <!-- Nama Suami -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Nama Suami*</label>
                    <input
                        type="text"
                        id="input_husband_name"
                        oninput="clearProfileError('husband_name')"
                        placeholder="cth. Dimas Pratama, S.E"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] placeholder-[#A0988A] transition-colors" />
                    <p id="err_husband_name" class="hidden flex items-center gap-1.5 text-[#E76F51] font-semibold text-xs mt-1.5">
                        <span>⚠</span><span>Nama Suami wajib diisi</span>
                    </p>
                </div>

                <!-- Nomor Whatsapp -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Nomor Whatsapp*</label>
                    <input
                        type="tel"
                        id="input_phone"
                        oninput="clearProfileError('phone')"
                        placeholder="cth. 081234567890"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] placeholder-[#A0988A] transition-colors" />
                    <p id="err_phone" class="hidden flex items-center gap-1.5 text-[#E76F51] font-semibold text-xs mt-1.5">
                        <span>⚠</span><span>Nomor WhatsApp wajib diisi</span>
                    </p>
                </div>

                <!-- Jenis Bisnis -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Jenis Bisnis</label>
                    <select
                        id="input_type_id"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] transition-colors cursor-pointer">
                        @foreach ($businessTypes as $type)
                        <option value="{{ $type->id }}">{{ $type->business_name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Sudah Berapa Lama Berjalan -->
                <div>
                    <label class="block text-sm font-semibold text-[#2C3E50] mb-2">Sudah Berapa Lama Berjalan</label>
                    <select
                        id="input_duration"
                        class="w-full px-4 py-3.5 rounded-xl bg-[#F4EFE6] border border-[#E0D7C8] focus:outline-none focus:ring-2 focus:ring-[#2A9D8F]/40 text-[#2C3E50] transition-colors cursor-pointer">
                        <option value="Baru merintis / < 6 Bulan">Baru merintis / &lt; 6 Bulan</option>
                        <option value="6 Bulan - 1 Tahun">6 Bulan - 1 Tahun</option>
                        <option value="1 - 3 Tahun" selected>1 - 3 Tahun</option>
                        <option value="3 - 5 Tahun">3 - 5 Tahun</option>
                        <option value="> 5 Tahun">&gt; 5 Tahun</option>
                    </select>
                </div>

                <!-- Action Buttons -->
                <div class="flex items-center justify-end gap-4 mt-10 pt-6 border-t border-[#E8DFD2]">
                    <button
                        type="button"
                        onclick="goToStep(1)"
                        class="px-6 py-3 rounded-full border border-[#2A9D8F] text-[#2A9D8F] font-semibold text-sm hover:bg-[#2A9D8F]/10 transition-colors cursor-pointer">
                        kembali
                    </button>
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 px-7 py-3 rounded-full bg-[#2A9D8F] hover:bg-[#238276] text-white font-semibold text-sm shadow-sm hover:shadow transition-all cursor-pointer">
                        <span>Lanjut ke Pertanyaan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </button>
                </div>
            </form>
        </section>


        <!-- ========================================================
             STEP 3: KUESIONER ASESMEN (12 PERTANYAAN / 6 DIMENSI)
        ======================================================== -->
        <section id="step-3" class="hidden">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- Sidebar Kiri -->
                <div class="lg:col-span-4 lg:sticky lg:top-8 lg:max-h-[calc(100vh-4rem)] lg:overflow-y-auto bg-[#FAF7F2] rounded-3xl p-6 border border-[#EBE4D8] shadow-sm">
                    <!-- Role Pill -->
                    <div id="role-badge" class="mb-6">
                        <!-- Injected by JS -->
                    </div>

                    <!-- Stepper Categories -->
                    <div id="stepper-container" class="relative pl-3 space-y-6">
                        <!-- Injected by JS -->
                    </div>

                    <!-- Total Progress Bar -->
                    <div class="mt-8 pt-6 border-t border-[#E8DFD2]">
                        <div class="flex justify-between text-xs font-semibold text-[#64748B] mb-2">
                            <span>Total Terjawab</span>
                            <span id="answered-counter">0 / 12</span>
                        </div>
                        <div class="w-full bg-[#E8DFD2] rounded-full h-2">
                            <div id="progress-bar-fill" class="bg-[#2A9D8F] h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>
                </div>

                <!-- Panel Kanan: Kategori & Pertanyaan -->
                <div class="lg:col-span-8 space-y-6">
                    <!-- Category Header -->
                    <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                        <h2 id="current-category-name" class="text-2xl md:text-3xl font-extrabold text-[#264653] mb-1">
                            <!-- Injected by JS -->
                        </h2>
                        <p class="text-[#64748B] text-sm">
                            Jawab berdasarkan kondisi bisnis saat ini
                        </p>
                    </div>

                    <!-- Questions Container -->
                    <div id="questions-wrapper" class="space-y-6">
                        <!-- Injected by JS -->
                    </div>

                    <!-- Nav Buttons -->
                    <div class="flex items-center justify-between pt-4">
                        <button
                            type="button"
                            onclick="handlePrevCategory()"
                            class="px-6 py-3 rounded-full border border-[#CBD5E1] text-[#64748B] hover:text-[#2C3E50] font-semibold text-sm hover:bg-[#FAF7F2] transition-colors cursor-pointer">
                            Sebelumnya
                        </button>

                        <button
                            type="button"
                            id="btn-next-category"
                            onclick="handleNextCategory()"
                            disabled
                            class="inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-semibold text-sm transition-all shadow-sm bg-[#CBD5E1] text-[#94A3B8] cursor-not-allowed">
                            <span id="btn-next-text">Lanjut</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>
        </section>


        <!-- ========================================================
             STEP 4: HASIL ASESMEN
        ======================================================== -->
        <section id="step-4" class="hidden max-w-4xl mx-auto space-y-8">
            <!-- Hero Result -->
            <div class="bg-[#FAF7F2] rounded-3xl p-8 md:p-12 border border-[#EBE4D8] shadow-sm text-center relative overflow-hidden">
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-semibold bg-[#2A9D8F]/10 text-[#2A9D8F] mb-4">
                    <span>✨</span> Hasil Analisis Pasangan
                </div>

                <h2 id="result-profile-name" class="text-3xl md:text-5xl font-black text-[#264653] tracking-tight mb-2">
                    Power Couple
                </h2>
                <p id="result-couple-names" class="text-base md:text-lg text-[#64748B] max-w-xl mx-auto mb-8">
                    Selamat untuk Dimas & Sarah (Mamina Baby Spa)
                </p>

                <!-- Dual Score -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 max-w-2xl mx-auto mb-8">
                    <div class="bg-[#FFF4EE] border border-[#FCD9C6] rounded-2xl p-6 text-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#E76F51] mb-1">
                            Skor Istri (Kapabilitas & Layanan)
                        </div>
                        <div id="result-wife-score" class="text-4xl md:text-5xl font-extrabold text-[#E76F51]">
                            0%
                        </div>
                        <p class="text-xs text-[#9C6D58] mt-2">
                            Rata-rata kompetensi klinis, menu layanan, riset
                        </p>
                    </div>

                    <div class="bg-[#EAF7F4] border border-[#C5ECE4] rounded-2xl p-6 text-center">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#2A9D8F] mb-1">
                            Skor Suami (Bisnis & Sistem)
                        </div>
                        <div id="result-husband-score" class="text-4xl md:text-5xl font-extrabold text-[#2A9D8F]">
                            0%
                        </div>
                        <p class="text-xs text-[#4F7D75] mt-2">
                            Rata-rata rencana bisnis, keuangan, data
                        </p>
                    </div>
                </div>

                <!-- Description Profile -->
                <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-6 border border-[#EBE4D8] text-left max-w-2xl mx-auto mb-8">
                    <h4 class="font-bold text-[#264653] text-sm mb-2 flex items-center gap-2">
                        <span>🏆</span> Karakteristik Profil:
                    </h4>
                    <p id="result-profile-desc" class="text-sm text-[#5C6B73] leading-relaxed">
                        -
                    </p>
                </div>

                <!-- Action / Share WhatsApp -->
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a
                        id="wa-share-link"
                        href="#"
                        target="_blank"
                        class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1EBE5D] text-white font-semibold text-sm shadow-md transition-all cursor-pointer">
                        <span>📲</span>
                        <span>Bagikan Hasil ke WhatsApp</span>
                    </a>

                    <button
                        type="button"
                        onclick="resetAssessment()"
                        class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#FAF7F2] border border-[#CBD5E1] text-[#64748B] hover:text-[#2C3E50] font-semibold text-sm hover:bg-white transition-all cursor-pointer">
                        <span>🔄</span>
                        <span>Ulangi Asesmen</span>
                    </button>
                </div>
            </div>

            <!-- Breakdown 6 Dimensi -->
            <div class="bg-[#FAF7F2] rounded-3xl p-8 md:p-10 border border-[#EBE4D8] shadow-sm">
                <h3 class="text-xl md:text-2xl font-bold text-[#264653] mb-2">
                    Rincian 6 Dimensi & Level Rekomendasi
                </h3>
                <p class="text-sm text-[#64748B] mb-6">
                    Evaluasi kondisi tiap aspek bisnis berdasarkan respon kuesioner kalian:
                </p>

                <div id="dimension-cards-container" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Injected by JS -->
                </div>

                <!-- Legend -->
                <div class="mt-8 pt-6 border-t border-[#E8DFD2] flex flex-wrap items-center gap-6 text-xs text-[#64748B]">
                    <span class="font-semibold text-[#264653]">Keterangan Level:</span>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                        <span>≥ 70% : Baik / Pertahankan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
                        <span>45% – 69% : Perlu Ditingkatkan</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                        <span>&lt; 45% : Prioritas Perbaikan</span>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <!-- Raw Data Passed from Controller -->
    <script>
        const categoriesData = @json($categories);
        const businessTypesData = @json($businessTypes);
        const totalQuestionsCount = categoriesData.reduce((sum, cat) => sum + cat.questions.length, 0);

        let currentCategoryIndex = 0;
        let answers = {}; // { [question_id]: score }
        let currentStep = 1;

        const scaleLabels = [{
                score: 1,
                label: 'Belum Sama Sekali'
            },
            {
                score: 2,
                label: 'Sudah Mulai'
            },
            {
                score: 3,
                label: 'Cukup Baik'
            },
            {
                score: 4,
                label: 'Sudah Baik'
            },
            {
                score: 5,
                label: 'Sangat Baik'
            }
        ];

        function goToStep(step) {
            currentStep = step;
            document.getElementById('step-1').classList.toggle('hidden', step !== 1);
            document.getElementById('step-2').classList.toggle('hidden', step !== 2);
            document.getElementById('step-3').classList.toggle('hidden', step !== 3);
            document.getElementById('step-4').classList.toggle('hidden', step !== 4);
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });

            if (step === 3) {
                renderCategory(currentCategoryIndex);
            }
        }

        function clearProfileError(fieldKey) {
            const input = document.getElementById(`input_${fieldKey}`);
            const err = document.getElementById(`err_${fieldKey}`);
            if (input) {
                input.classList.remove('border-[#E76F51]', 'bg-[#FFF4EE]', 'focus:ring-[#E76F51]/30');
                input.classList.add('border-[#E0D7C8]', 'bg-[#F4EFE6]', 'focus:ring-[#2A9D8F]/40');
            }
            if (err) err.classList.add('hidden');

            const allFilled = ['business_name', 'wife_name', 'husband_name', 'phone']
                .every(k => document.getElementById(`input_${k}`)?.value.trim());
            if (allFilled) {
                document.getElementById('profile-warning-banner')?.classList.add('hidden');
            }
        }

        function validateAndGoToStep3() {
            const fields = [
                { key: 'business_name', label: 'Nama Bisnis' },
                { key: 'wife_name', label: 'Nama Istri' },
                { key: 'husband_name', label: 'Nama Suami' },
                { key: 'phone', label: 'Nomor WhatsApp' },
            ];

            const missing = [];
            fields.forEach(({ key, label }) => {
                const input = document.getElementById(`input_${key}`);
                const err = document.getElementById(`err_${key}`);
                const isEmpty = !input.value.trim();

                err.classList.toggle('hidden', !isEmpty);
                if (isEmpty) {
                    missing.push(label);
                    input.classList.remove('border-[#E0D7C8]', 'bg-[#F4EFE6]', 'focus:ring-[#2A9D8F]/40');
                    input.classList.add('border-[#E76F51]', 'bg-[#FFF4EE]', 'focus:ring-[#E76F51]/30');
                } else {
                    input.classList.remove('border-[#E76F51]', 'bg-[#FFF4EE]', 'focus:ring-[#E76F51]/30');
                    input.classList.add('border-[#E0D7C8]', 'bg-[#F4EFE6]', 'focus:ring-[#2A9D8F]/40');
                }
            });

            const banner = document.getElementById('profile-warning-banner');
            const bannerText = document.getElementById('profile-warning-text');

            if (missing.length > 0) {
                bannerText.textContent = `Mohon lengkapi kolom wajib berikut sebelum melanjutkan: ${missing.join(', ')}.`;
                banner.classList.remove('hidden');
                banner.scrollIntoView({ behavior: 'smooth', block: 'center' });
                return;
            }

            banner.classList.add('hidden');
            goToStep(3);
        }

        function renderCategory(catIdx) {
            currentCategoryIndex = catIdx;
            const cat = categoriesData[catIdx];
            if (!cat) return;

            // Pisahkan kategori berdasarkan kolom 'role' dari database
            const wifeCategories = categoriesData.filter(c => (c.role || 'wife') === 'wife');
            const husbandCategories = categoriesData.filter(c => c.role === 'husband');

            // Cek apakah semua pertanyaan pada kategori Istri sudah dijawab
            const isWifeSectionDone = wifeCategories.every(c => c.questions.every(q => !!answers[q.id]));
            const isCurrentWife = (cat.role || 'wife') === 'wife';
            const isHusbandLocked = !isWifeSectionDone && isCurrentWife;

            document.getElementById('role-badge').innerHTML = '';

            // Helper untuk merender daftar item per kelompok (Istri / Suami)
            function buildGroupStepper(items, activeColor, isLocked, subtitleText) {
                let html = `<div class="space-y-4">`;
                items.forEach((c, localIdx) => {
                    // Cari index asli kategori ini di dalam categoriesData
                    const idx = categoriesData.findIndex(item => item.id === c.id);
                    const isCurrent = idx === catIdx;
                    const isComplete = c.questions.every(q => !!answers[q.id]);
                    const canClick = !isLocked && (idx <= currentCategoryIndex || isComplete);

                    html += `
                        <div ${canClick ? `onclick="renderCategory(${idx})"` : ''}
                             class="relative flex items-start gap-3.5 transition-all ${
                                 isLocked ? 'cursor-not-allowed' : canClick ? 'cursor-pointer hover:opacity-100' : 'cursor-default'
                             } ${isCurrent ? 'opacity-100' : 'opacity-80'}">
                            
                            ${localIdx < items.length - 1 ? `
                                <div class="absolute left-[13px] top-[26px] w-[2px] h-[calc(100%+4px)]"
                                     style="background-color: ${!isLocked && isComplete ? activeColor : '#E0D7C8'};"></div>
                            ` : ''}

                            <div class="relative z-10">
                                ${isLocked ? `
                                    <div class="w-7 h-7 rounded-full border-2 border-[#D5C9B8] bg-[#EFEAE1] flex items-center justify-center">
                                        <div class="w-2 h-2 rounded-full bg-[#C5B9A8]"></div>
                                    </div>
                                ` : isComplete ? `
                                    <div class="w-7 h-7 rounded-full text-white flex items-center justify-center text-xs font-bold shadow-xs"
                                         style="background-color: ${activeColor};">✓</div>
                                ` : isCurrent ? `
                                    <div class="w-7 h-7 rounded-full border-2 bg-[#FAF7F2] flex items-center justify-center"
                                         style="border-color: ${activeColor};">
                                        <div class="w-2.5 h-2.5 rounded-full" style="background-color: ${activeColor};"></div>
                                    </div>
                                ` : `
                                    <div class="w-7 h-7 rounded-full border-2 border-[#D5C9B8] bg-[#FAF7F2] flex items-center justify-center">
                                        <div class="w-2 h-2 rounded-full bg-[#D5C9B8]"></div>
                                    </div>
                                `}
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-bold leading-tight ${
                                    isLocked ? 'text-[#94A3B8]' : isCurrent ? 'text-[#264653]' : 'text-[#64748B]'
                                }">
                                    ${c.category_name}
                                </h4>
                                <p class="text-[11px] text-[#94A3B8] truncate mt-0.5">
                                    ${subtitleText}
                                </p>
                            </div>
                        </div>
                    `;
                });
                html += `</div>`;
                return html;
            }

            document.getElementById('stepper-container').className = 'space-y-6';
            document.getElementById('stepper-container').innerHTML = `
                <!-- SECTION 1: BAGIAN ISTRI -->
                <div>
                    <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl bg-[#FFE5D9] text-[#E76F51] font-bold text-xs mb-4">
                        <span>👩‍⚕️</span><span>Bagian Istri</span>
                    </div>
                    <div class="pl-2">
                        ${buildGroupStepper(wifeCategories, '#E76F51', false, 'Kapabilitas & layanan')}
                    </div>
                </div>

                <div class="border-t border-[#E8DFD2]"></div>

                <!-- SECTION 2: BAGIAN SUAMI -->
                <div class="transition-all duration-300 ${isHusbandLocked ? 'opacity-45 grayscale select-none' : 'opacity-100'}">
                    <div class="flex items-center justify-between mb-4">
                        <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-2xl ${
                            isHusbandLocked ? 'bg-[#E2E8F0] text-[#64748B]' : 'bg-[#D8F3DC] text-[#2D6A4F]'
                        } font-bold text-xs">
                            <span>👨‍💼</span><span>Bagian Suami</span>
                        </div>
                        ${isHusbandLocked ? `<span class="text-[11px] font-medium text-[#94A3B8]">🔒 Terkunci</span>` : ''}
                    </div>
                    <div class="pl-2">
                        ${buildGroupStepper(husbandCategories, '#2A9D8F', isHusbandLocked, 'Bisnis & sistem')}
                    </div>
                </div>
            `;

            // 3. Category Title
            document.getElementById('current-category-name').innerText = cat.category_name;

            // 4. Render Questions
            // 4. Render Questions
            let questionsHtml = '';
            const previousQuestionsCount = categoriesData
                .slice(0, catIdx)
                .reduce((sum, c) => sum + c.questions.length, 0);

            cat.questions.forEach((q, qIndex) => {
                const qNum = previousQuestionsCount + (qIndex + 1);
                const currentScore = answers[q.id] || null;

                // WAJIB ADA: Menyusun tombol lingkaran skor 1 - 5
                let scalesHtml = '';
                scaleLabels.forEach(opt => {
                    const isSelected = currentScore === opt.score;
                    scalesHtml += `
                        <button
                            type="button"
                            onclick="selectScore(${q.id}, ${opt.score})"
                            class="flex flex-col items-center group cursor-pointer bg-transparent border-0 p-0 focus:outline-none"
                        >
                            <div class="w-12 h-12 md:w-16 md:h-16 rounded-full flex items-center justify-center font-bold text-lg md:text-xl transition-all duration-200 border-2 ${
                                isSelected 
                                    ? 'bg-[#2A9D8F] text-white border-[#2A9D8F] shadow-md scale-105'
                                    : 'bg-transparent border-[#CBD5E1] text-[#2C3E50] group-hover:border-[#2A9D8F]/60 group-hover:bg-[#F0ECE1]'
                            }">
                                ${opt.score}
                            </div>
                            <span class="text-[10px] md:text-xs text-center mt-2 leading-tight transition-colors ${
                                isSelected ? 'font-bold text-[#2A9D8F]' : 'text-[#64748B]'
                            }">
                                ${opt.label}
                            </span>
                        </button>
                    `;
                });

                questionsHtml += `
                    <div class="bg-[#FAF7F2] rounded-3xl p-6 md:p-8 border border-[#EBE4D8] shadow-sm">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#94A3B8] mb-2">
                            PERTANYAAN ${qNum}/${totalQuestionsCount}
                        </div>
                        <h3 class="text-base md:text-lg font-semibold text-[#2C3E50] leading-snug mb-8">
                            ${q.question}
                        </h3>
                        <div class="grid grid-cols-5 gap-2 md:gap-4 max-w-xl mx-auto">
                            ${scalesHtml}
                        </div>
                    </div>
                `;
            });
            document.getElementById('questions-wrapper').innerHTML = questionsHtml;

            // 5. Update Progress & Next Button state
            updateProgressState();
        }

        function selectScore(questionId, score) {
            answers[questionId] = score;
            renderCategory(currentCategoryIndex);
        }

        function updateProgressState() {
            const answeredCount = Object.keys(answers).length;
            document.getElementById('answered-counter').innerText = `${answeredCount} / ${totalQuestionsCount}`;
            document.getElementById('progress-bar-fill').style.width = totalQuestionsCount > 0 ?
                `${(answeredCount / totalQuestionsCount) * 100}%` :
                '0%';

            const cat = categoriesData[currentCategoryIndex];
            const isCatComplete = cat.questions.every(q => !!answers[q.id]);
            const nextBtn = document.getElementById('btn-next-category');
            const nextText = document.getElementById('btn-next-text');

            if (currentCategoryIndex === categoriesData.length - 1) {
                nextText.innerText = 'Lihat Hasil Asesmen';
            } else {
                nextText.innerText = 'Lanjut';
            }

            if (isCatComplete) {
                nextBtn.disabled = false;
                nextBtn.className = 'inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-semibold text-sm transition-all shadow-md hover:shadow-lg bg-[#2A9D8F] hover:bg-[#238276] text-white cursor-pointer transform hover:-translate-y-0.5';
            } else {
                nextBtn.disabled = true;
                nextBtn.className = 'inline-flex items-center gap-2 px-8 py-3.5 rounded-full font-semibold text-sm transition-all shadow-sm bg-[#CBD5E1] text-[#94A3B8] cursor-not-allowed';
            }
        }

        function handlePrevCategory() {
            if (currentCategoryIndex > 0) {
                renderCategory(currentCategoryIndex - 1);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } else {
                goToStep(2);
            }
        }

        function handleNextCategory() {
            if (currentCategoryIndex < categoriesData.length - 1) {
                renderCategory(currentCategoryIndex + 1);
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            } else {
                submitAssessment();
            }
        }

        async function submitAssessment() {
            const nextBtn = document.getElementById('btn-next-category');
            nextBtn.disabled = true;
            document.getElementById('btn-next-text').innerText = 'Memproses...';

            const payload = {
                business_name: document.getElementById('input_business_name').value.trim(),
                wife_name: document.getElementById('input_wife_name').value.trim(),
                husband_name: document.getElementById('input_husband_name').value.trim(),
                phone: document.getElementById('input_phone').value.trim(),
                type_id: parseInt(document.getElementById('input_type_id').value),
                duration: document.getElementById('input_duration').value,
                answers: answers
            };

            try {
                const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const res = await fetch('/assessment/submit', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': token
                    },
                    body: JSON.stringify(payload)
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    displayResult(data);
                    goToStep(4);
                } else {
                    alert(data.message || 'Terjadi kesalahan saat memproses jawaban.');
                }
            } catch (err) {
                console.error(err);
                alert('Gagal menghubungi server.');
            } finally {
                nextBtn.disabled = false;
                document.getElementById('btn-next-text').innerText = 'Lihat Hasil Asesmen';
            }
        }

        function displayResult(res) {
            document.getElementById('result-profile-name').innerText = res.profileName;
            document.getElementById('result-couple-names').innerHTML = `Selamat untuk <strong>${res.user.wife_name}</strong> & <strong>${res.user.husband_name}</strong> (${res.user.business_name})`;
            document.getElementById('result-wife-score').innerText = `${res.wifeScore}%`;
            document.getElementById('result-husband-score').innerText = `${res.husbandScore}%`;

            const descriptions = {
                'Power Couple': 'Kalian berdua memiliki sinergi yang sangat kuat! Layanan dan kapabilitas klinis sangat prima, diimbangi oleh sistem dan tata kelola bisnis yang mapan. Fokus kalian sekarang adalah scale-up dan delegasi.',
                'Skill Master': 'Kualitas layanan dan kepuasan pasien sangat tinggi, namun pondasi bisnis, pencatatan keuangan, dan strategi marketing masih perlu distandarisasi agar bisnis tidak bergantung 100% pada tenaga sendiri.',
                'Businessman Tanpa Produk': 'Visi bisnis, rencana omzet, dan pembukuan sangat rapi! Namun inovasi menu layanan dan standarisasi klinis perlu segera ditingkatkan agar klien loyal dan repeat order tinggi.',
                'Dreamer Couple': 'Kalian memiliki antusiasme besar dalam membangun usaha bersama, namun baik layanan klinis maupun sistem bisnis memerlukan pendampingan intensif dari dasar agar tidak boncos.',
                'Growing Couple': 'Pertumbuhan bisnis kalian sangat positif! Fondasi sudah terbentuk dengan baik dan tinggal merapikan beberapa dimensi kunci agar melesat menjadi Power Couple.',
                'Builder Couple': 'Kalian sedang dalam fase membangun pilar-pilar penting dalam bisnis. Pastikan pembagian peran antara suami dan istri semakin diperjelas.'
            };
            document.getElementById('result-profile-desc').innerText = descriptions[res.profileName] || 'Profil pasangan pembangun bisnis bersama.';

            // WhatsApp link
            const waText = encodeURIComponent(`Halo! Kami berdua baru saja menyelesaikan Couplepreneur Matrix Assessment untuk ${res.user.business_name}. Profil kami adalah *${res.profileName}* (Skor Istri: ${res.wifeScore}%, Skor Suami: ${res.husbandScore}%)!`);
            document.getElementById('wa-share-link').href = `https://wa.me/?text=${waText}`;

            // Render 6 Dimension Cards
            let dimHtml = '';
            res.dimensionScores.forEach(dim => {
                const isWife = dim.role === 'wife';
                const isGreen = dim.score >= 70;
                const isYellow = dim.score >= 45 && dim.score < 70;
                const barColor = isGreen ? 'bg-emerald-500' : isYellow ? 'bg-amber-400' : 'bg-rose-500';
                const badgeColor = isGreen ?
                    'bg-emerald-50 text-emerald-700 border-emerald-200' :
                    isYellow ?
                    'bg-amber-50 text-amber-700 border-amber-200' :
                    'bg-rose-50 text-rose-700 border-rose-200';

                dimHtml += `
                    <div class="bg-white rounded-2xl p-5 border border-[#EBE4D8] flex flex-col justify-between">
                        <div class="flex items-start justify-between gap-4 mb-3">
                            <div>
                                <span class="text-[10px] uppercase font-bold tracking-wider px-2 py-0.5 rounded-md ${
                                    isWife ? 'bg-[#FFE5D9] text-[#E76F51]' : 'bg-[#D8F3DC] text-[#2D6A4F]'
                                }">
                                    ${isWife ? 'Istri' : 'Suami'}
                                </span>
                                <h4 class="text-base font-bold text-[#264653] mt-1.5">
                                    ${dim.name}
                                </h4>
                            </div>
                            <div class="text-right">
                                <span class="text-2xl font-black text-[#264653]">${dim.score}%</span>
                            </div>
                        </div>

                        <div class="w-full bg-[#E8DFD2] rounded-full h-2 mb-3">
                            <div class="h-2 rounded-full ${barColor}" style="width: ${dim.score}%"></div>
                        </div>

                        <div class="flex items-center justify-between text-xs pt-2 border-t border-[#F0ECE1]">
                            <span class="text-[#94A3B8]">Status:</span>
                            <span class="font-semibold inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] border ${badgeColor}">
                                <span class="w-1.5 h-1.5 rounded-full ${barColor}"></span>
                                ${dim.level.label}
                            </span>
                        </div>
                    </div>
                `;
            });
            document.getElementById('dimension-cards-container').innerHTML = dimHtml;
        }

        function resetAssessment() {
            answers = {};
            currentCategoryIndex = 0;
            goToStep(1);
        }
    </script>
</body>

</html>