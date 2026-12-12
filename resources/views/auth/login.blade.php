<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In — Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-editorial { font-family: 'Newsreader', Georgia, Cambria, serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F5F4F0] text-zinc-900 flex flex-col lg:flex-row selection:bg-[#0F1D1B] selection:text-[#E5C278]">
    {{-- Left Architectural Editorial Panel --}}
    <div class="hidden lg:flex lg:w-[46%] xl:w-[45%] bg-[#0F1D1B] text-stone-200 flex-col justify-between p-10 xl:p-12 border-r border-teal-950 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.045] pointer-events-none"
             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        {{-- Top Brand Crest --}}
        <div class="relative z-10 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-lg bg-[#19302C] border border-[#D4A853]/45 flex items-center justify-center text-[#E5C278] shrink-0 group-hover:border-[#E5C278] transition-colors">
                    <i class="fa-solid fa-staff-snake text-base"></i>
                </div>
                <div>
                    <div class="text-sm font-semibold tracking-tight text-white leading-snug">Maryam Abacha Hospital</div>
                    <div class="text-[10px] uppercase tracking-[0.15em] text-[#E5C278]/85">Women &amp; Children · Sokoto</div>
                </div>
            </a>
            <a href="{{ route('home') }}" class="text-xs text-stone-400 hover:text-white inline-flex items-center gap-1.5 transition-colors">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Home
            </a>
        </div>

        {{-- Center Framed Hospital Image + Editorial Copy --}}
        <div class="relative z-10 my-8 space-y-6">
            <div class="rounded-xl overflow-hidden border border-white/15 bg-[#162724] shadow-xl">
                <div class="relative">
                    <img src="{{ asset('images/landing/hero-hospital.jpg') }}"
                         alt="Maryam Abacha Women and Children Hospital, Sokoto"
                         class="w-full h-56 xl:h-64 object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#091311]/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between text-[10.5px] tabular-nums-mono">
                        <span class="text-[#E5C278] uppercase tracking-[0.14em]">Sultan Abubakar Way · Sokoto</span>
                        <span class="inline-flex items-center gap-1.5 text-emerald-300">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span> 24/7 Open
                        </span>
                    </div>
                </div>
            </div>

            <div>
                <h1 class="font-editorial text-3xl xl:text-[36px] font-medium text-white leading-[1.15] tracking-tight">
                    Coordinated maternal &amp; pediatric care for <span class="italic text-[#E5C278]">every family</span>.
                </h1>
                <p class="mt-3 text-xs xl:text-sm text-stone-300/90 leading-relaxed max-w-md">
                    Secure access for hospital administrators, attending physicians, and patients—unifying antenatal queues, pediatric charts, lab orders, and prescriptions.
                </p>
            </div>
        </div>

        {{-- Bottom Operational Footer --}}
        <div class="relative z-10 pt-5 border-t border-white/10 grid grid-cols-2 gap-4 text-xs">
            <div>
                <div class="text-stone-400 text-[11px]">Maternity &amp; SCBU Emergency</div>
                <div class="mt-0.5 font-semibold text-white tabular-nums-mono">+234 800 000 0001</div>
            </div>
            <div class="text-right">
                <div class="text-stone-400 text-[11px]">Outpatient Clinics</div>
                <div class="mt-0.5 font-semibold text-white tabular-nums-mono">08:00 – 17:00 WAT</div>
            </div>
        </div>
    </div>

    {{-- Right Sign-In Form Panel --}}
    <div class="flex-1 flex flex-col justify-between px-5 py-7 sm:px-10 lg:px-14 xl:px-20">
        {{-- Top Utility Row --}}
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:hidden">
                <div class="w-9 h-9 rounded-lg bg-[#0F1D1B] border border-[#D4A853]/40 text-[#E5C278] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-staff-snake text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold text-zinc-900">Maryam Abacha Hospital</div>
                    <div class="text-[10px] uppercase tracking-[0.13em] text-stone-500">Sokoto · Clinical Portal</div>
                </div>
            </a>
            <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-1.5 text-xs font-medium text-stone-500 hover:text-zinc-900 transition-colors">
                <i class="fa-solid fa-arrow-left text-[10px]"></i>
                Back to Hospital Website
            </a>
            <a href="{{ route('register') }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">
                New Patient? Register <i class="fa-solid fa-arrow-right text-[10px] ml-0.5"></i>
            </a>
        </div>

        {{-- Centered Auth Form Card --}}
        <div class="w-full max-w-[440px] mx-auto my-8">
            <div class="mb-6">
                <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                    Clinical Information System
                </div>
                <h2 class="font-editorial text-3xl sm:text-[34px] font-medium text-zinc-900 tracking-tight mt-1">
                    Sign in to your portal
                </h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Select your role below and enter your hospital credentials.</p>
            </div>

            @if(session('status'))
                <div class="mb-5 px-4 py-3 rounded-lg bg-teal-50 border border-teal-200 text-teal-900 text-xs sm:text-sm flex items-center gap-2.5">
                    <i class="fa-solid fa-circle-info text-teal-700"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-700 mt-0.5"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <div class="bg-white border border-stone-200/90 rounded-xl p-6 sm:p-7 shadow-sm">
                <form method="POST" action="{{ route('login.attempt') }}" id="login-form" class="space-y-4">
                    @csrf
                    <input type="hidden" name="portal" id="portal-input" value="{{ old('portal', request()->query('portal', 'doctor')) }}">

                    {{-- 3-Role Segmented Selector --}}
                    <div>
                        <label class="block text-[11px] font-semibold uppercase tracking-wider text-stone-500 mb-2">Portal Access</label>
                        <div class="grid grid-cols-3 gap-1.5 p-1 bg-[#F5F4F0] rounded-lg border border-stone-200/90">
                            <button type="button"
                                    data-portal-tab="admin"
                                    onclick="selectPortal('admin')"
                                    class="portal-tab flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-md text-xs font-semibold transition-all cursor-pointer">
                                <i class="fa-solid fa-user-shield text-[11px]"></i>
                                <span>Admin</span>
                            </button>
                            <button type="button"
                                    data-portal-tab="doctor"
                                    onclick="selectPortal('doctor')"
                                    class="portal-tab flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-md text-xs font-semibold transition-all cursor-pointer">
                                <i class="fa-solid fa-user-doctor text-[11px]"></i>
                                <span>Doctor</span>
                            </button>
                            <button type="button"
                                    data-portal-tab="patient"
                                    onclick="selectPortal('patient')"
                                    class="portal-tab flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-md text-xs font-semibold transition-all cursor-pointer">
                                <i class="fa-solid fa-hospital-user text-[11px]"></i>
                                <span>Patient</span>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-semibold text-stone-700 mb-1.5">Email Address</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                <i class="fa-regular fa-envelope text-xs"></i>
                            </span>
                            <input id="email"
                                   name="email"
                                   type="email"
                                   value="{{ old('email') }}"
                                   required
                                   autocomplete="email"
                                   placeholder="name@mawch-sokoto.org"
                                   class="w-full pl-9 pr-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg text-zinc-900 placeholder:text-stone-400 focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15 transition-colors">
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-semibold text-stone-700 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                <i class="fa-solid fa-lock text-xs"></i>
                            </span>
                            <input id="password"
                                   name="password"
                                   type="password"
                                   required
                                   autocomplete="current-password"
                                   placeholder="Enter your password"
                                   class="w-full pl-9 pr-10 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg text-zinc-900 placeholder:text-stone-400 focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15 transition-colors">
                            <button type="button"
                                    onclick="togglePassword('password', 'login-eye')"
                                    class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-zinc-700 cursor-pointer"
                                    aria-label="Show or hide password">
                                <i id="login-eye" class="fa-regular fa-eye text-xs"></i>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between pt-0.5">
                        <label class="inline-flex items-center gap-2 text-xs text-stone-600 cursor-pointer">
                            <input type="checkbox" name="remember" class="rounded border-stone-300 text-teal-800 focus:ring-teal-700">
                            <span>Keep me signed in</span>
                        </label>
                        <span class="tabular-nums-mono text-[11px] text-stone-400">MAWCH-HMS</span>
                    </div>

                    <button type="submit"
                            class="w-full py-3 px-4 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                        <span>Sign In to Portal</span>
                        <i class="fa-solid fa-arrow-right text-xs text-[#E5C278]"></i>
                    </button>
                </form>

                {{-- Quick Demo Account Fill --}}
                <div class="mt-6 pt-5 border-t border-stone-200/80">
                    <div class="text-[10.5px] font-semibold uppercase tracking-[0.14em] text-stone-400 mb-2.5">Demo Accounts (One-Click Fill)</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                        <button type="button"
                                onclick="fillDemo('admin', 'admin@mawch-sokoto.org', 'password')"
                                class="text-left px-3 py-2.5 rounded-lg bg-[#FAF9F6] border border-stone-200 hover:border-teal-800/50 hover:bg-teal-50/40 transition-colors cursor-pointer">
                            <div class="text-xs font-semibold text-zinc-900 flex items-center gap-1.5">
                                <i class="fa-solid fa-user-shield text-teal-700 text-[11px]"></i>
                                Admin
                            </div>
                            <div class="text-[10px] text-stone-500 tabular-nums-mono truncate mt-0.5">admin@mawch...</div>
                        </button>
                        <button type="button"
                                onclick="fillDemo('doctor', 'doctor@mawch-sokoto.org', 'password')"
                                class="text-left px-3 py-2.5 rounded-lg bg-[#FAF9F6] border border-stone-200 hover:border-teal-800/50 hover:bg-teal-50/40 transition-colors cursor-pointer">
                            <div class="text-xs font-semibold text-zinc-900 flex items-center gap-1.5">
                                <i class="fa-solid fa-stethoscope text-teal-700 text-[11px]"></i>
                                Doctor
                            </div>
                            <div class="text-[10px] text-stone-500 tabular-nums-mono truncate mt-0.5">doctor@mawch...</div>
                        </button>
                        <button type="button"
                                onclick="fillDemo('patient', 'patient@mawch-sokoto.org', 'password')"
                                class="text-left px-3 py-2.5 rounded-lg bg-[#FAF9F6] border border-stone-200 hover:border-teal-800/50 hover:bg-teal-50/40 transition-colors cursor-pointer">
                            <div class="text-xs font-semibold text-zinc-900 flex items-center gap-1.5">
                                <i class="fa-solid fa-user text-teal-700 text-[11px]"></i>
                                Patient
                            </div>
                            <div class="text-[10px] text-stone-500 tabular-nums-mono truncate mt-0.5">patient@mawch...</div>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Bottom Copyright --}}
        <div class="text-center text-[11px] text-stone-400">
            &copy; {{ now()->year }} Maryam Abacha Women &amp; Children Hospital, Sokoto · Sokoto State Ministry of Health
        </div>
    </div>

    <script>
        function selectPortal(role) {
            document.getElementById('portal-input').value = role;
            document.querySelectorAll('.portal-tab').forEach((btn) => {
                const active = btn.getAttribute('data-portal-tab') === role;
                btn.className = active
                    ? 'portal-tab flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-md text-xs font-semibold transition-all cursor-pointer bg-[#0F1D1B] text-white shadow-xs'
                    : 'portal-tab flex items-center justify-center gap-1.5 py-2.5 px-2 rounded-md text-xs font-semibold transition-all cursor-pointer text-stone-500 hover:text-zinc-900';
            });
        }

        function fillDemo(role, email, password) {
            selectPortal(role);
            document.getElementById('email').value = email;
            document.getElementById('password').value = password;
        }

        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fa-regular fa-eye-slash text-xs' : 'fa-regular fa-eye text-xs';
        }

        selectPortal(document.getElementById('portal-input').value || 'doctor');
    </script>
</body>
</html>
