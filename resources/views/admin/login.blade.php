<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Login – Mamina CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Nunito', sans-serif;
        }

        body {
            background-color: #F5EFE6;
        }

        .gradient-panel {
            background: linear-gradient(135deg, #F9C5D5 0%, #BDEAE5 100%);
        }

        .btn-teal {
            background-color: #2BBFB3;
            transition: background-color 0.2s ease;
        }

        .btn-teal:hover {
            background-color: #24A99E;
        }

        .input-field {
            border: 1px solid #E2D9CE;
            background-color: #FAF7F3;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .input-field:focus {
            outline: none;
            border-color: #2BBFB3;
            box-shadow: 0 0 0 3px rgba(43, 191, 179, 0.15);
        }

        /* 3D Key+Shield Illustration using CSS */
        .key-shield {
            font-size: 90px;
            line-height: 1;
            filter: drop-shadow(4px 8px 12px rgba(0, 0, 0, 0.25));
        }

        @keyframes float {

            0%,
            100% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-8px);
            }
        }

        .floating {
            animation: float 3s ease-in-out infinite;
        }
    </style>
</head>

<body class="min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-3xl">
        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden flex flex-col md:flex-row min-h-[480px]">

            <!-- ===================== LEFT PANEL ===================== -->
            <div class="gradient-panel md:w-5/12 flex flex-col items-center justify-between p-8 relative">

                <!-- Brand -->
                <div class="text-center">
                    <h1 class="text-2xl font-black text-[#3D3D3D] tracking-wide">Couplepreneur</h1>
                    <p class="text-xs font-semibold text-[#5A5A5A] tracking-widest mt-1 uppercase">Content Management System</p>
                </div>

                <!-- Illustration -->
                <div class="floating my-6">
                    <!-- 3D key & shield SVG illustration -->
                    <svg width="160" height="160" viewBox="0 0 160 160" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Shield body -->
                        <path d="M80 20 L130 42 L130 85 C130 115 80 140 80 140 C80 140 30 115 30 85 L30 42 Z"
                            fill="url(#shieldGrad)" filter="url(#shadow)" />
                        <!-- Shield shine -->
                        <path d="M80 25 L122 44 L122 83 C122 110 80 133 80 133 C80 133 38 110 38 83 L38 44 Z"
                            fill="url(#shieldInner)" />
                        <!-- Keyhole circle -->
                        <circle cx="80" cy="82" r="14" fill="url(#keyholeBg)" filter="url(#shadow)" />
                        <circle cx="80" cy="82" r="10" fill="white" opacity="0.9" />
                        <circle cx="80" cy="80" r="5" fill="#5A9FD4" />
                        <rect x="77" y="84" width="6" height="10" rx="2" fill="#5A9FD4" />

                        <!-- Key body -->
                        <g transform="translate(50, 90) rotate(-35)">
                            <!-- Key ring -->
                            <circle cx="0" cy="0" r="18" fill="url(#keyGrad)" filter="url(#keyShadow)" />
                            <circle cx="0" cy="0" r="11" fill="url(#keyHoleBg)" />
                            <!-- Key shaft -->
                            <rect x="14" y="-5" width="45" height="10" rx="5" fill="url(#keyGrad)" />
                            <!-- Key teeth -->
                            <rect x="42" y="5" width="6" height="10" rx="2" fill="url(#keyGrad)" />
                            <rect x="52" y="5" width="6" height="8" rx="2" fill="url(#keyGrad)" />
                        </g>

                        <!-- Stars/sparkles -->
                        <circle cx="140" cy="30" r="3" fill="#FFD700" opacity="0.8" />
                        <circle cx="20" cy="50" r="2" fill="#FFD700" opacity="0.6" />
                        <circle cx="145" cy="80" r="2" fill="#FFD700" opacity="0.7" />

                        <!-- Gradients -->
                        <defs>
                            <linearGradient id="shieldGrad" x1="30" y1="20" x2="130" y2="140" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#6BB8E8" />
                                <stop offset="100%" stop-color="#3A7CB8" />
                            </linearGradient>
                            <linearGradient id="shieldInner" x1="38" y1="25" x2="122" y2="133" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#8DCFEF" stop-opacity="0.6" />
                                <stop offset="100%" stop-color="#5BAAD4" stop-opacity="0.3" />
                            </linearGradient>
                            <linearGradient id="keyGrad" x1="-18" y1="-18" x2="60" y2="20" gradientUnits="userSpaceOnUse">
                                <stop offset="0%" stop-color="#FFE066" />
                                <stop offset="50%" stop-color="#F5C518" />
                                <stop offset="100%" stop-color="#D4A017" />
                            </linearGradient>
                            <radialGradient id="keyHoleBg">
                                <stop offset="0%" stop-color="#FFF5CC" />
                                <stop offset="100%" stop-color="#E8B800" />
                            </radialGradient>
                            <radialGradient id="keyholeBg">
                                <stop offset="0%" stop-color="#7BBCDE" />
                                <stop offset="100%" stop-color="#4A90C4" />
                            </radialGradient>
                            <filter id="shadow" x="-20%" y="-20%" width="140%" height="140%">
                                <feDropShadow dx="3" dy="6" stdDeviation="4" flood-opacity="0.25" />
                            </filter>
                            <filter id="keyShadow" x="-30%" y="-30%" width="160%" height="160%">
                                <feDropShadow dx="2" dy="4" stdDeviation="3" flood-opacity="0.3" />
                            </filter>
                        </defs>
                    </svg>
                </div>

                <!-- Bottom Text -->
                <div class="text-center">
                    <h2 class="text-2xl font-black text-[#2D2D2D] leading-snug">Kelola Kontenmu!</h2>
                    <p class="text-xs text-[#4A4A4A] mt-2 leading-relaxed max-w-[200px] mx-auto">
                        Panel admin terpisah dari login member. Hanya admin yang dapat mengakses halaman ini.
                    </p>
                </div>
            </div>

            <!-- ===================== RIGHT PANEL ===================== -->
            <div class="md:w-7/12 flex flex-col justify-center px-8 py-10">

                <!-- Header -->
                <div class="mb-7">
                    <h2 class="text-3xl font-black" style="color: #E8826A;">Selamat Datang</h2>
                    <p class="text-sm text-gray-500 mt-1">Masuk ke panel admin Mamina CMS</p>
                </div>

                <!-- Error messages -->
                @if ($errors->any())
                <div class="mb-4 p-3 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm">
                    {{ $errors->first() }}
                </div>
                @endif

                @if (session('status'))
                <div class="mb-4 p-3 rounded-xl bg-green-50 border border-green-200 text-green-600 text-sm">
                    {{ session('status') }}
                </div>
                @endif

                <!-- Login Form -->
                <form method="POST" action="{{ route('login') }}" class="space-y-4">
                    @csrf

                    <!-- Username Field -->
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                                    <circle cx="12" cy="7" r="4" />
                                </svg>
                            </span>
                            <input
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="Contoh: 08123456789"
                                class="input-field w-full pl-10 pr-4 py-3 rounded-xl text-sm text-gray-700"
                                required
                                autofocus>
                        </div>
                    </div>

                    <!-- Password Field -->
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="text-sm font-semibold text-gray-700">Password</label>
                        </div>
                        <div class="relative">
                            <span class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="11" width="18" height="11" rx="2" ry="2" />
                                    <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                                </svg>
                            </span>
                            <input
                                type="password"
                                name="password"
                                id="passwordInput"
                                placeholder="••••••••"
                                class="input-field w-full pl-10 pr-11 py-3 rounded-xl text-sm text-gray-700"
                                required>
                            <button type="button"
                                onclick="togglePassword()"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600 focus:outline-none">
                                <svg id="eyeIcon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                    <circle cx="12" cy="12" r="3" />
                                </svg>
                                <svg id="eyeOffIcon" class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24" />
                                    <line x1="1" y1="1" x2="23" y2="23" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Remember me -->
                    <div class="flex items-center justify-between mb-1">
                        <div style="display: flex; align-items: center; gap: 0.5rem;">
                            <input type="checkbox" name="remember" id="remember"
                                class="w-4 h-4 rounded border-gray-300 accent-teal-500">
                            <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
                        </div>
                        <a href="{{ route('password.request') }}"
                            class="text-xs font-semibold flex items-center justify-between"
                            style="color: #E8826A; justify-content: flex-end;">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit"
                        class="btn-teal w-full py-3 rounded-xl text-white font-bold text-sm tracking-wide mt-2">
                        Masuk ke CMS
                    </button>
                </form>

            </div>
            <!-- End Right Panel -->
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const eyeIcon = document.getElementById('eyeIcon');
            const eyeOffIcon = document.getElementById('eyeOffIcon');

            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.classList.add('hidden');
                eyeOffIcon.classList.remove('hidden');
            } else {
                input.type = 'password';
                eyeIcon.classList.remove('hidden');
                eyeOffIcon.classList.add('hidden');
            }
        }
    </script>
</body>

</html>