<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient Registration — Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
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
    {{-- Left Editorial Intake Panel --}}
    <div class="hidden lg:flex lg:w-[42%] xl:w-[41%] bg-[#0F1D1B] text-stone-200 flex-col justify-between p-10 xl:p-12 border-r border-teal-950 relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.045] pointer-events-none"
             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 40px 40px;">
        </div>

        <div class="relative z-10 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-lg bg-[#19302C] border border-[#D4A853]/45 flex items-center justify-center text-[#E5C278] shrink-0">
                    <i class="fa-solid fa-staff-snake text-base"></i>
                </div>
                <div>
                    <div class="text-sm font-semibold tracking-tight text-white">Maryam Abacha Hospital</div>
                    <div class="text-[10px] uppercase tracking-[0.15em] text-[#E5C278]/85">Women &amp; Children · Sokoto</div>
                </div>
            </a>
            <a href="{{ route('home') }}" class="text-xs text-stone-400 hover:text-white inline-flex items-center gap-1.5">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Home
            </a>
        </div>

        <div class="relative z-10 my-8 space-y-6">
            <div class="rounded-xl overflow-hidden border border-white/15 bg-[#162724] shadow-xl">
                <img src="{{ asset('images/landing/maternal-care.jpg') }}"
                     alt="Antenatal consultation at Maryam Abacha Hospital, Sokoto"
                     class="w-full h-52 object-cover">
            </div>

            <div>
                <div class="tabular-nums-mono text-[10.5px] uppercase tracking-[0.16em] text-[#E5C278]">
                    New Patient Intake
                </div>
                <h1 class="font-editorial text-3xl xl:text-[34px] font-medium text-white leading-[1.15] mt-1.5">
                    Open your permanent <span class="italic text-[#E5C278]">MAWCH</span> patient chart.
                </h1>
            </div>

            <div class="space-y-3 text-xs text-stone-300">
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-teal-500/15 border border-teal-400/25 text-teal-300 flex items-center justify-center shrink-0 tabular-nums-mono text-[10px] font-bold">01</span>
                    <span>Receive an instant <strong class="text-white tabular-nums-mono">MAWCH-xxxxx</strong> Medical Record Number upon registration.</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-teal-500/15 border border-teal-400/25 text-teal-300 flex items-center justify-center shrink-0 tabular-nums-mono text-[10px] font-bold">02</span>
                    <span>Book antenatal, pediatric, or specialist outpatient visits directly from your phone.</span>
                </div>
                <div class="flex items-start gap-3">
                    <span class="w-6 h-6 rounded-md bg-teal-500/15 border border-teal-400/25 text-teal-300 flex items-center justify-center shrink-0 tabular-nums-mono text-[10px] font-bold">03</span>
                    <span>View lab results, vaccination timelines, prescriptions, and printable receipts anytime.</span>
                </div>
            </div>
        </div>

        <div class="relative z-10 pt-5 border-t border-white/10 text-xs text-stone-400 flex items-center justify-between">
            <span>SOCHEMA &amp; NHIA Supported</span>
            <span class="tabular-nums-mono text-stone-300">Sokoto State</span>
        </div>
    </div>

    {{-- Right Intake Form Panel --}}
    <div class="flex-1 flex flex-col justify-between px-5 py-7 sm:px-10 lg:px-14 xl:px-16">
        <div class="flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 lg:hidden">
                <div class="w-9 h-9 rounded-lg bg-[#0F1D1B] border border-[#D4A853]/40 text-[#E5C278] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-staff-snake text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold text-zinc-900">Maryam Abacha Hospital</div>
                    <div class="text-[10px] uppercase tracking-[0.13em] text-stone-500">Sokoto · New Patient Intake</div>
                </div>
            </a>
            <a href="{{ route('home') }}" class="hidden lg:inline-flex items-center gap-1.5 text-xs font-medium text-stone-500 hover:text-zinc-900">
                <i class="fa-solid fa-arrow-left text-[10px]"></i> Back to Hospital Website
            </a>
            <a href="{{ route('login', ['portal' => 'patient']) }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">
                Already have a chart? Sign In
            </a>
        </div>

        <div class="w-full max-w-xl mx-auto my-8">
            <div class="mb-6">
                <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                    Patient Portal Registration
                </div>
                <h2 class="font-editorial text-3xl sm:text-[34px] font-medium text-zinc-900 tracking-tight mt-1">
                    Create your patient chart
                </h2>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">Complete your intake details below. Your MAWCH Medical Record Number is generated automatically.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-xs">
                    <div class="font-semibold mb-1 flex items-center gap-1.5">
                        <i class="fa-solid fa-circle-exclamation text-rose-700"></i>
                        Please fix the following:
                    </div>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white border border-stone-200/90 rounded-xl p-6 sm:p-7 shadow-sm">
                <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                    @csrf

                    {{-- Section 1: Personal Info --}}
                    <div>
                        <div class="text-[10.5px] font-semibold uppercase tracking-[0.14em] text-stone-400 mb-3">1. Personal Information</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Full Legal Name</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                        <i class="fa-regular fa-user text-xs"></i>
                                    </span>
                                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="e.g. Hafsat Muhammad"
                                           class="w-full pl-9 pr-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Email Address</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                        <i class="fa-regular fa-envelope text-xs"></i>
                                    </span>
                                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com"
                                           class="w-full pl-9 pr-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Phone Number</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                        <i class="fa-solid fa-phone text-xs"></i>
                                    </span>
                                    <input type="text" name="phone" value="{{ old('phone') }}" required placeholder="+234 800 000 0000"
                                           class="w-full pl-9 pr-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Section 2: Clinical Demographics --}}
                    <div class="pt-4 border-t border-stone-100">
                        <div class="text-[10.5px] font-semibold uppercase tracking-[0.14em] text-stone-400 mb-3">2. Clinical Basics</div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Date of Birth</label>
                                <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" required
                                       class="w-full px-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Gender</label>
                                <select name="gender" required
                                        class="w-full px-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                    <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                                    <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                                    <option value="Other" @selected(old('gender') === 'Other')>Other</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Blood Group</label>
                                <select name="blood_group"
                                        class="w-full px-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                    <option value="">Unknown</option>
                                    @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                                        <option value="{{ $bg }}" @selected(old('blood_group') === $bg)>{{ $bg }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- Section 3: Account Security --}}
                    <div class="pt-4 border-t border-stone-100">
                        <div class="text-[10.5px] font-semibold uppercase tracking-[0.14em] text-stone-400 mb-3">3. Portal Security</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Password</label>
                                <div class="relative">
                                    <input id="reg-password" type="password" name="password" required placeholder="Min. 8 characters"
                                           class="w-full pl-3.5 pr-10 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                                    <button type="button" onclick="toggleRegPassword('reg-password', 'reg-eye')"
                                            class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-stone-400 hover:text-zinc-700 cursor-pointer" aria-label="Toggle password visibility">
                                        <i id="reg-eye" class="fa-regular fa-eye text-xs"></i>
                                    </button>
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-semibold text-stone-700 mb-1.5">Confirm Password</label>
                                <input type="password" name="password_confirmation" required placeholder="Repeat password"
                                       class="w-full px-3.5 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="w-full py-3 px-4 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                        <span>Create Patient Chart</span>
                        <i class="fa-solid fa-arrow-right text-xs text-[#E5C278]"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center text-[11px] text-stone-400">
            &copy; {{ now()->year }} Maryam Abacha Women &amp; Children Hospital, Sokoto · Sokoto State Ministry of Health
        </div>
    </div>

    <script>
        function toggleRegPassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);
            if (!input || !icon) return;
            const isHidden = input.type === 'password';
            input.type = isHidden ? 'text' : 'password';
            icon.className = isHidden ? 'fa-regular fa-eye-slash text-xs' : 'fa-regular fa-eye text-xs';
        }
    </script>
</body>
</html>
