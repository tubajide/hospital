<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
    <meta name="description" content="Specialist maternal, neonatal, and pediatric healthcare in Sokoto. Book outpatient appointments, access medical records, and coordinate clinical care.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;0,6..72,600;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-editorial {
            font-family: 'Newsreader', Georgia, Cambria, serif;
        }
    </style>
</head>
<body class="bg-[#F5F4F0] text-zinc-900 antialiased selection:bg-[#0F1D1B] selection:text-[#E5C278]">
    {{-- Top Institutional Utility Strip --}}
    <div class="bg-[#091311] text-stone-300 text-[11px] border-b border-white/[0.08]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5 truncate">
                <span class="inline-flex items-center gap-1.5 text-[#E5C278] font-medium">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    24/7 Maternity &amp; Pediatric Emergency
                </span>
                <span class="hidden md:inline text-white/15">|</span>
                <span class="hidden md:inline text-stone-400">Sultan Abubakar Way, Sokoto State, Nigeria</span>
            </div>
            <div class="flex items-center gap-4 shrink-0">
                <button type="button" data-open-popout="popout-visitor-guide"
                        class="hidden sm:inline-flex items-center gap-1.5 text-stone-300 hover:text-[#E5C278] transition-colors cursor-pointer">
                    <i class="fa-regular fa-clock text-[10px]"></i>
                    <span>Hours &amp; Triage Desk</span>
                </button>
                <span class="tabular-nums-mono text-stone-200 font-medium">
                    <i class="fa-solid fa-phone text-teal-400 mr-1 text-[10px]"></i>+234 800 000 0001
                </span>
            </div>
        </div>
    </div>

    {{-- Sticky Main Navigation --}}
    <header class="sticky top-0 z-40 bg-[#F5F4F0]/92 backdrop-blur-md border-b border-stone-200/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 sm:h-[74px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 min-w-0 group">
                <div class="w-10 h-10 rounded-lg bg-[#0F1D1B] border border-[#D4A853]/45 flex items-center justify-center text-[#E5C278] shadow-xs shrink-0 group-hover:border-[#E5C278] transition-colors">
                    <i class="fa-solid fa-staff-snake text-sm"></i>
                </div>
                <div class="leading-tight min-w-0">
                    <div class="text-sm sm:text-[15px] font-semibold tracking-tight text-zinc-900 truncate">
                        Maryam Abacha Hospital
                    </div>
                    <div class="text-[10px] uppercase tracking-[0.14em] text-stone-500 font-medium truncate mt-0.5">
                        Women &amp; Children · Sokoto
                    </div>
                </div>
            </a>

            {{-- Desktop Nav --}}
            <nav class="hidden lg:flex items-center gap-8 text-[13.5px] font-medium text-stone-600">
                <a href="#departments" class="hover:text-zinc-950 transition-colors">Clinical Units</a>
                <a href="#care-standards" class="hover:text-zinc-950 transition-colors">Maternal &amp; Child Care</a>
                <a href="#specialists" class="hover:text-zinc-950 transition-colors">Specialists</a>
                <button type="button" data-open-popout="popout-visitor-guide" class="hover:text-zinc-950 transition-colors cursor-pointer">
                    Visitor Info
                </button>
            </nav>

            {{-- Desktop CTA --}}
            <div class="hidden sm:flex items-center gap-2.5 shrink-0">
                @auth
                    <a href="{{ route(Auth::user()->dashboardRoute()) }}"
                       class="px-4 py-2.5 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold transition-colors inline-flex items-center gap-2 shadow-xs">
                        <i class="fa-solid fa-table-columns text-[11px] text-[#E5C278]"></i>
                        <span>Open Portal</span>
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="px-4 py-2.5 rounded-lg border border-stone-300/90 bg-white hover:border-stone-400 hover:bg-stone-50 text-xs font-semibold text-zinc-800 transition-colors">
                        Sign In
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-4 py-2.5 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold transition-colors inline-flex items-center gap-2 shadow-xs">
                        <span>Register Patient</span>
                        <i class="fa-solid fa-arrow-right text-[10px] text-[#E5C278]"></i>
                    </a>
                @endauth
            </div>

            {{-- Mobile Menu Toggle --}}
            <button type="button"
                    onclick="toggleLandingMenu()"
                    class="lg:hidden w-9 h-9 rounded-lg border border-stone-300 bg-white text-zinc-800 hover:bg-stone-50 flex items-center justify-center shrink-0 cursor-pointer"
                    aria-label="Toggle menu">
                <i id="landing-menu-icon" class="fa-solid fa-bars text-sm"></i>
            </button>
        </div>

        {{-- Mobile Nav Drawer --}}
        <div id="landing-mobile-menu" class="hidden lg:hidden border-t border-stone-200 bg-white px-4 py-4 space-y-1 shadow-lg">
            <a href="#departments" onclick="toggleLandingMenu(false)" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-800 hover:bg-stone-100">Clinical Units</a>
            <a href="#care-standards" onclick="toggleLandingMenu(false)" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-800 hover:bg-stone-100">Maternal &amp; Child Care</a>
            <a href="#specialists" onclick="toggleLandingMenu(false)" class="block px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-800 hover:bg-stone-100">Specialists</a>
            <button type="button" onclick="toggleLandingMenu(false); openPopout('popout-visitor-guide');" class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-zinc-800 hover:bg-stone-100 cursor-pointer">
                Hours &amp; Visitor Guide
            </button>
            <div class="pt-3 mt-2 border-t border-stone-200 flex flex-col gap-2 sm:hidden">
                @auth
                    <a href="{{ route(Auth::user()->dashboardRoute()) }}" class="w-full py-2.5 text-center rounded-lg bg-[#0F1D1B] text-white text-xs font-semibold">Open Portal</a>
                @else
                    <a href="{{ route('login') }}" class="w-full py-2.5 text-center rounded-lg border border-stone-300 text-zinc-800 text-xs font-semibold">Sign In</a>
                    <a href="{{ route('register') }}" class="w-full py-2.5 text-center rounded-lg bg-[#0F1D1B] text-white text-xs font-semibold">Register Patient Chart</a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Architectural Deep-Pine Hero Section --}}
    <section class="relative overflow-hidden bg-[#0F1D1B] text-stone-200">
        {{-- Subtle Architectural Blueprint Grid --}}
        <div class="absolute inset-0 opacity-[0.045] pointer-events-none"
             style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 44px 44px;">
        </div>
        {{-- Soft Top Warm Hairline --}}
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#E5C278]/40 to-transparent"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                {{-- Left Editorial Copy --}}
                <div class="lg:col-span-6">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/[0.06] border border-[#E5C278]/30 text-[11px] font-medium tracking-[0.12em] uppercase text-[#E5C278] mb-6">
                        <i class="fa-solid fa-hospital text-[10px]"></i>
                        Sokoto State Specialist Centre
                    </div>

                    <h1 class="font-editorial text-4xl sm:text-5xl lg:text-[54px] font-medium text-white leading-[1.08] tracking-[-0.015em]">
                        Dignified maternal &amp; pediatric care for <span class="italic text-[#E5C278]">every family</span> in Sokoto.
                    </h1>

                    <p class="mt-5 text-sm sm:text-[15.5px] text-stone-300/90 leading-relaxed max-w-xl">
                        Maryam Abacha Women &amp; Children Hospital pairs specialist obstetrics, neonatology, and child health with a unified digital clinical portal for patients, attending physicians, and hospital administrators.
                    </p>

                    <div class="mt-8 flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                        <a href="{{ route('login', ['portal' => 'patient']) }}"
                           class="px-5 py-3.5 rounded-lg bg-[#E5C278] hover:bg-[#d8b466] text-[#0F1D1B] text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2 shadow-sm">
                            <i class="fa-regular fa-calendar-check"></i>
                            <span>Book Visit · Patient Portal</span>
                        </a>
                        <a href="{{ route('login', ['portal' => 'doctor']) }}"
                           class="px-5 py-3.5 rounded-lg bg-white/[0.07] hover:bg-white/[0.13] border border-white/15 text-white text-sm font-semibold transition-colors inline-flex items-center justify-center gap-2">
                            <i class="fa-solid fa-user-doctor text-teal-300"></i>
                            <span>Physician Sign In</span>
                        </a>
                    </div>

                    {{-- Structured Metrics Strip --}}
                    <div class="mt-10 pt-8 border-t border-white/10 grid grid-cols-3 gap-4 sm:gap-8">
                        <div>
                            <div class="tabular-nums-mono text-2xl sm:text-[26px] font-semibold text-white">24/7</div>
                            <div class="text-xs text-stone-400 mt-1">Maternity &amp; SCBU</div>
                        </div>
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <div class="tabular-nums-mono text-2xl sm:text-[26px] font-semibold text-white">{{ $stats['doctors'] }}+</div>
                            <div class="text-xs text-stone-400 mt-1">Attending Consultants</div>
                        </div>
                        <div class="border-l border-white/10 pl-4 sm:pl-6">
                            <div class="tabular-nums-mono text-2xl sm:text-[26px] font-semibold text-white">{{ $stats['departments'] }}</div>
                            <div class="text-xs text-stone-400 mt-1">Specialist Units</div>
                        </div>
                    </div>
                </div>

                {{-- Right Framed Architectural Photograph --}}
                <div class="lg:col-span-6">
                    <div class="relative">
                        {{-- Offset Warm-Gold Architectural Frame Accent --}}
                        <div class="hidden sm:block absolute -inset-2.5 rounded-2xl border border-[#E5C278]/20 pointer-events-none"></div>

                        <div class="relative rounded-xl overflow-hidden border border-white/15 bg-[#162724] shadow-2xl">
                            <img src="{{ asset('images/landing/hero-hospital.jpg') }}"
                                 alt="Maryam Abacha Women and Children Hospital, Sokoto exterior entrance"
                                 class="w-full h-[290px] sm:h-[400px] lg:h-[460px] object-cover">

                            {{-- Subtle Bottom Gradient for Caption Legibility --}}
                            <div class="absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-[#091311]/90 via-[#091311]/45 to-transparent"></div>

                            {{-- Grounded Caption Inside Frame --}}
                            <div class="absolute inset-x-0 bottom-0 p-4 sm:p-5 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                                <div>
                                    <div class="tabular-nums-mono text-[10px] uppercase tracking-[0.16em] text-[#E5C278]">
                                        Main Entrance · Sokoto
                                    </div>
                                    <div class="text-sm font-semibold text-white mt-0.5">
                                        Outpatient &amp; Antenatal Clinics Open Mon – Sat
                                    </div>
                                </div>
                                <button type="button" data-open-popout="popout-visitor-guide"
                                        class="self-start sm:self-auto px-3 py-1.5 rounded-md bg-white/15 hover:bg-white/25 backdrop-blur-xs border border-white/20 text-white text-[11px] font-semibold transition-colors inline-flex items-center gap-1.5 cursor-pointer shrink-0">
                                    <i class="fa-regular fa-clock text-[#E5C278]"></i>
                                    <span>Clinic Hours</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Institutional Accreditation & Trust Strip --}}
    <div class="bg-white border-b border-stone-200/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-xs text-stone-600">
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-[#F5F4F0] border border-stone-200 flex items-center justify-center text-teal-800 shrink-0">
                        <i class="fa-solid fa-shield-heart text-[11px]"></i>
                    </span>
                    <span class="font-medium text-zinc-800">SOCHEMA &amp; NHIA Accredited</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-[#F5F4F0] border border-stone-200 flex items-center justify-center text-teal-800 shrink-0">
                        <i class="fa-solid fa-file-medical text-[11px]"></i>
                    </span>
                    <span class="font-medium text-zinc-800">Digital MAWCH Patient Charts</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-[#F5F4F0] border border-stone-200 flex items-center justify-center text-teal-800 shrink-0">
                        <i class="fa-solid fa-baby text-[11px]"></i>
                    </span>
                    <span class="font-medium text-zinc-800">Dedicated Neonatal SCBU</span>
                </div>
                <div class="flex items-center gap-2.5">
                    <span class="w-7 h-7 rounded-md bg-[#F5F4F0] border border-stone-200 flex items-center justify-center text-teal-800 shrink-0">
                        <i class="fa-solid fa-prescription-bottle-medical text-[11px]"></i>
                    </span>
                    <span class="font-medium text-zinc-800">On-Site Lab &amp; E-Pharmacy</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Live Public Health Announcements Strip (From MySQL) --}}
    @if(isset($announcements) && $announcements->isNotEmpty())
        <section class="bg-[#FAF9F6] border-b border-stone-200/90 py-4">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col lg:flex-row lg:items-center gap-3">
                    <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-teal-900 shrink-0">
                        <span class="w-6 h-6 rounded bg-[#0F1D1B] text-[#E5C278] flex items-center justify-center">
                            <i class="fa-solid fa-bullhorn text-[10px]"></i>
                        </span>
                        Hospital Notices
                    </div>
                    <div class="flex-1 grid grid-cols-1 md:grid-cols-2 gap-3">
                        @foreach($announcements->take(2) as $notice)
                            <div class="px-3.5 py-2.5 rounded-lg bg-white border border-stone-200/90 flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-zinc-900">{{ $notice->title }}</div>
                                    <p class="text-[11px] text-stone-600 mt-0.5 line-clamp-1">{{ $notice->body }}</p>
                                </div>
                                <x-status-badge :status="$notice->category" class="shrink-0" />
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Clinical Units Section (Numbered Architectural Cards) --}}
    <section id="departments" class="py-16 sm:py-24 bg-[#F5F4F0] border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12">
                <div class="max-w-2xl">
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        01 / Clinical Departments
                    </div>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-medium text-zinc-900 tracking-tight mt-2 leading-tight">
                        Specialized wings built around mothers, newborns, and children.
                    </h2>
                </div>
                <p class="text-sm text-stone-600 max-w-md leading-relaxed">
                    Every clinical wing connects directly to our electronic health record—ensuring vitals, lab results, and prescriptions follow each patient seamlessly.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @php
                    $units = [
                        [
                            'num' => '01',
                            'icon' => 'fa-solid fa-person-pregnant',
                            'title' => 'Maternity & Antenatal',
                            'desc' => 'High-risk obstetrics, antenatal ultrasound clinics, safe delivery suites, and structured 6-week postnatal follow-up.',
                            'meta' => 'Antenatal Wing · 24/7 Labor Ward',
                        ],
                        [
                            'num' => '02',
                            'icon' => 'fa-solid fa-child-reaching',
                            'title' => 'Pediatric Outpatient',
                            'desc' => 'Childhood illness consultations, routine immunization schedules, growth monitoring, and pediatric respiratory care.',
                            'meta' => 'Peds Clinic · Mon – Sat',
                        ],
                        [
                            'num' => '03',
                            'icon' => 'fa-solid fa-baby',
                            'title' => 'Special Care Baby Unit',
                            'desc' => 'Dedicated neonatal stabilization, phototherapy, premature newborn monitoring, and kangaroo mother care support.',
                            'meta' => 'SCBU Ward 1B · 24/7 Care',
                        ],
                        [
                            'num' => '04',
                            'icon' => 'fa-solid fa-microscope',
                            'title' => 'Diagnostics & Pharmacy',
                            'desc' => 'On-site hematology, urinalysis, malaria screening, obstetric imaging, and electronic prescription dispensing.',
                            'meta' => 'Central Lab · Rx Dispensary',
                        ],
                    ];
                @endphp

                @foreach($units as $u)
                    <div class="group bg-white rounded-xl p-6 border border-stone-200/90 hover:border-teal-800/40 hover:shadow-md transition-all duration-200 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-11 h-11 rounded-lg bg-[#0F1D1B] text-[#E5C278] flex items-center justify-center group-hover:bg-[#19302C] transition-colors">
                                    <i class="{{ $u['icon'] }} text-sm"></i>
                                </span>
                                <span class="tabular-nums-mono text-xs font-semibold text-stone-300 group-hover:text-teal-700 transition-colors">{{ $u['num'] }}</span>
                            </div>
                            <h3 class="text-base font-semibold text-zinc-900">{{ $u['title'] }}</h3>
                            <p class="text-xs text-stone-600 mt-2.5 leading-relaxed">{{ $u['desc'] }}</p>
                        </div>
                        <div class="mt-6 pt-3.5 border-t border-stone-100 tabular-nums-mono text-[11px] text-teal-800 font-medium">
                            {{ $u['meta'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Editorial Care Highlights with Generated Photography --}}
    <section id="care-standards" class="py-16 sm:py-24 bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-20 lg:space-y-28">
            {{-- Feature 1: Maternal Care --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6">
                    <figure>
                        <div class="rounded-xl overflow-hidden border border-stone-200/90 bg-[#F5F4F0] shadow-sm">
                            <img src="{{ asset('images/landing/maternal-care.jpg') }}"
                                 alt="Obstetrician consulting with an expectant mother at Maryam Abacha Hospital"
                                 class="w-full h-[270px] sm:h-[370px] object-cover hover:scale-[1.015] transition-transform duration-500">
                        </div>
                        <figcaption class="mt-3 flex items-center justify-between text-[11px] text-stone-500 tabular-nums-mono">
                            <span>FIG. 01 — ANTENATAL &amp; MATERNAL-FETAL CONSULTATION</span>
                            <span class="text-teal-800">SUITE 104</span>
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-6">
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        02 / Maternal Health
                    </div>
                    <h3 class="font-editorial text-3xl sm:text-[36px] font-medium text-zinc-900 tracking-tight mt-2 leading-[1.15]">
                        Structured antenatal care from first booking to safe delivery.
                    </h3>
                    <p class="text-sm sm:text-[15px] text-stone-600 mt-4 leading-relaxed">
                        Every expectant mother receives a permanent <span class="tabular-nums-mono font-semibold text-zinc-900">MAWCH</span> Medical Record Number, enabling our obstetricians to monitor blood pressure trends, laboratory panels, and prescriptions across every trimester.
                    </p>

                    <div class="mt-6 space-y-3 border-t border-stone-200/80 pt-6">
                        <div class="flex items-start gap-3 text-sm text-zinc-800">
                            <span class="w-5 h-5 rounded-full bg-teal-50 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </span>
                            <span>SOCHEMA &amp; NHIA health scheme support alongside Sokoto State maternal waivers.</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm text-zinc-800">
                            <span class="w-5 h-5 rounded-full bg-teal-50 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </span>
                            <span>Online appointment scheduling and medication refill requests via the Patient Portal.</span>
                        </div>
                        <div class="flex items-start gap-3 text-sm text-zinc-800">
                            <span class="w-5 h-5 rounded-full bg-teal-50 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-check text-[10px]"></i>
                            </span>
                            <span>Instant digital access to recorded vitals, lab reports, and physician care plans.</span>
                        </div>
                    </div>

                    <div class="mt-7">
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 text-xs font-semibold text-teal-900 hover:text-teal-700 border-b border-teal-800/40 pb-1 transition-colors">
                            <span>Register your antenatal patient chart</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Feature 2: Pediatric Care --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-center">
                <div class="lg:col-span-6 order-2 lg:order-1">
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        03 / Pediatrics &amp; Child Health
                    </div>
                    <h3 class="font-editorial text-3xl sm:text-[36px] font-medium text-zinc-900 tracking-tight mt-2 leading-[1.15]">
                        Attentive pediatric specialists for newborns and growing children.
                    </h3>
                    <p class="text-sm sm:text-[15px] text-stone-600 mt-4 leading-relaxed">
                        From newborn stabilization in our Special Care Baby Unit to childhood immunization and outpatient clinics, our pediatricians partner closely with parents to keep every child healthy and thriving.
                    </p>

                    <div class="mt-7 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="p-4 rounded-xl bg-[#F5F4F0] border border-stone-200/90">
                            <div class="w-8 h-8 rounded-lg bg-white border border-stone-200 text-teal-800 flex items-center justify-center mb-3">
                                <i class="fa-solid fa-syringe text-xs"></i>
                            </div>
                            <div class="text-sm font-semibold text-zinc-900">Immunization Clinic</div>
                            <p class="text-xs text-stone-600 mt-1 leading-relaxed">Routine childhood vaccines and reminders tracked on your child's digital record.</p>
                        </div>
                        <div class="p-4 rounded-xl bg-[#F5F4F0] border border-stone-200/90">
                            <div class="w-8 h-8 rounded-lg bg-white border border-stone-200 text-teal-800 flex items-center justify-center mb-3">
                                <i class="fa-solid fa-heart-pulse text-xs"></i>
                            </div>
                            <div class="text-sm font-semibold text-zinc-900">Growth &amp; Nutrition</div>
                            <p class="text-xs text-stone-600 mt-1 leading-relaxed">Longitudinal weight, vital signs, and developmental milestone assessments.</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 order-1 lg:order-2">
                    <figure>
                        <div class="rounded-xl overflow-hidden border border-stone-200/90 bg-[#F5F4F0] shadow-sm">
                            <img src="{{ asset('images/landing/pediatric-care.jpg') }}"
                                 alt="Pediatrician examining a young child alongside their mother"
                                 class="w-full h-[270px] sm:h-[370px] object-cover hover:scale-[1.015] transition-transform duration-500">
                        </div>
                        <figcaption class="mt-3 flex items-center justify-between text-[11px] text-stone-500 tabular-nums-mono">
                            <span>FIG. 02 — PEDIATRIC OUTPATIENT &amp; CHILD WELLNESS CLINIC</span>
                            <span class="text-teal-800">CLINIC 202</span>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </div>
    </section>

    {{-- Live Specialists Directory --}}
    <section id="specialists" class="py-16 sm:py-24 bg-[#F5F4F0] border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-12">
                <div>
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        04 / Attending Physicians
                    </div>
                    <h2 class="font-editorial text-3xl sm:text-4xl font-medium text-zinc-900 tracking-tight mt-2">
                        Meet our clinical specialists
                    </h2>
                </div>
                <a href="{{ route('login', ['portal' => 'patient']) }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-white border border-stone-300 hover:border-teal-800 text-xs font-semibold text-zinc-800 hover:text-teal-900 transition-colors self-start sm:self-auto">
                    <span>Sign in to book consultation</span>
                    <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                @foreach($doctors as $doc)
                    @php $prof = $doc->doctorProfile; @endphp
                    <div class="group bg-white rounded-xl p-5 border border-stone-200/90 hover:border-[#D4A853] hover:shadow-md transition-all duration-200 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="w-12 h-12 rounded-xl bg-[#0F1D1B] border border-[#D4A853]/35 text-[#E5C278] flex items-center justify-center text-sm font-semibold shrink-0">
                                    {{ $doc->initials() }}
                                </div>
                                <x-status-badge :status="$prof?->status ?? 'available'" />
                            </div>
                            <h3 class="text-[15px] font-semibold text-zinc-900 mt-4">{{ $doc->name }}</h3>
                            <div class="text-xs font-semibold text-teal-800 mt-0.5">{{ $prof?->specialty }}</div>
                            <div class="text-[11px] text-stone-500 mt-0.5">{{ $prof?->department }}</div>
                            @if($prof?->bio)
                                <p class="text-xs text-stone-600 mt-3 line-clamp-3 leading-relaxed">{{ $prof->bio }}</p>
                            @endif
                        </div>

                        <div class="pt-3.5 border-t border-stone-100 flex items-center justify-between text-[11px]">
                            <span class="tabular-nums-mono text-stone-500">{{ $prof?->room_number }}</span>
                            <a href="{{ route('login', ['portal' => 'patient']) }}"
                               class="font-semibold text-teal-800 hover:text-teal-950 inline-flex items-center gap-1">
                                Book <i class="fa-solid fa-chevron-right text-[9px]"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Weekly Clinic Schedule & SOCHEMA / NHIA Guide --}}
    <section id="schedule-guide" class="py-16 sm:py-24 bg-white border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10">
                {{-- Weekly Schedule Table --}}
                <div class="lg:col-span-7">
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        05 / Weekly Clinic Timetable
                    </div>
                    <h2 class="font-editorial text-3xl font-medium text-zinc-900 tracking-tight mt-2">
                        Outpatient, antenatal &amp; immunization days
                    </h2>
                    <p class="text-sm text-stone-600 mt-2">
                        Plan your visit ahead of time. Emergency maternity, labor ward, and acute pediatric care remain open 24 hours daily.
                    </p>

                    <div class="mt-6 bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr class="bg-[#FAF9F6] border-b border-stone-200 text-[10.5px] font-semibold uppercase tracking-wider text-stone-500">
                                        <th class="py-3 px-4">Clinic / Service</th>
                                        <th class="py-3 px-4">Days</th>
                                        <th class="py-3 px-4">Hours (WAT)</th>
                                        <th class="py-3 px-4">Location</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-stone-100">
                                    <tr>
                                        <td class="py-3 px-4 font-semibold text-zinc-900">Antenatal Booking &amp; Follow-Up</td>
                                        <td class="py-3 px-4 text-stone-600">Mon, Wed, Thu</td>
                                        <td class="py-3 px-4 tabular-nums-mono text-zinc-800">08:00 – 15:00</td>
                                        <td class="py-3 px-4 text-teal-800 font-medium">Antenatal Suite 104</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 font-semibold text-zinc-900">High-Risk Obstetrics &amp; Ultrasound</td>
                                        <td class="py-3 px-4 text-stone-600">Tue &amp; Thu</td>
                                        <td class="py-3 px-4 tabular-nums-mono text-zinc-800">09:00 – 15:00</td>
                                        <td class="py-3 px-4 text-teal-800 font-medium">Maternity Wing</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 font-semibold text-zinc-900">Pediatric Outpatient &amp; Growth</td>
                                        <td class="py-3 px-4 text-stone-600">Mon – Sat</td>
                                        <td class="py-3 px-4 tabular-nums-mono text-zinc-800">08:00 – 17:00</td>
                                        <td class="py-3 px-4 text-teal-800 font-medium">Peds Clinic 202</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 font-semibold text-zinc-900">Routine Childhood Immunization</td>
                                        <td class="py-3 px-4 text-stone-600">Mon, Wed, Fri</td>
                                        <td class="py-3 px-4 tabular-nums-mono text-zinc-800">08:00 – 14:30</td>
                                        <td class="py-3 px-4 text-teal-800 font-medium">Immunization Bay</td>
                                    </tr>
                                    <tr>
                                        <td class="py-3 px-4 font-semibold text-zinc-900">Postnatal &amp; SCBU Follow-Up</td>
                                        <td class="py-3 px-4 text-stone-600">Tue &amp; Fri</td>
                                        <td class="py-3 px-4 tabular-nums-mono text-zinc-800">09:00 – 15:00</td>
                                        <td class="py-3 px-4 text-teal-800 font-medium">SCBU Ward 1B</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- SOCHEMA / NHIA & Maternal Waiver Guide --}}
                <div class="lg:col-span-5">
                    <div class="h-full rounded-xl bg-[#0F1D1B] text-stone-200 p-6 sm:p-7 border border-teal-950 flex flex-col justify-between">
                        <div>
                            <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-[#E5C278]">
                                Health Coverage &amp; Waivers
                            </div>
                            <h3 class="font-editorial text-2xl sm:text-3xl font-medium text-white mt-2">
                                SOCHEMA, NHIA &amp; Maternal Care Support
                            </h3>
                            <p class="text-xs sm:text-sm text-stone-300/90 mt-2.5 leading-relaxed">
                                We accept state and federal contributory health schemes so mothers and children receive timely treatment without financial delay.
                            </p>

                            <div class="mt-6 space-y-3">
                                <div class="p-3.5 rounded-lg bg-[#162724] border border-white/10">
                                    <div class="text-xs font-semibold text-white flex items-center gap-2">
                                        <i class="fa-solid fa-shield-halved text-[#E5C278]"></i>
                                        SOCHEMA (Sokoto Contributory Health)
                                    </div>
                                    <p class="text-[11px] text-stone-300/85 mt-1">Bring your SOCHEMA enrollee card for verified antenatal, pediatric, and pharmacy coverage.</p>
                                </div>
                                <div class="p-3.5 rounded-lg bg-[#162724] border border-white/10">
                                    <div class="text-xs font-semibold text-white flex items-center gap-2">
                                        <i class="fa-solid fa-heart-circle-check text-teal-300"></i>
                                        Sokoto State Maternal &amp; Under-5 Waiver
                                    </div>
                                    <p class="text-[11px] text-stone-300/85 mt-1">Eligible safe deliveries, routine childhood vaccines, and emergency stabilization are supported under state maternal initiatives.</p>
                                </div>
                                <div class="p-3.5 rounded-lg bg-[#162724] border border-white/10">
                                    <div class="text-xs font-semibold text-white flex items-center gap-2">
                                        <i class="fa-solid fa-id-card text-teal-300"></i>
                                        NHIA Federal Enrollees
                                    </div>
                                    <p class="text-[11px] text-stone-300/85 mt-1">Verify your NHIA referral code at the Medical Records desk upon arrival.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                            <span class="text-stone-400">Need a MAWCH Card?</span>
                            <a href="{{ route('register') }}" class="font-semibold text-[#E5C278] hover:underline">
                                Register Online <i class="fa-solid fa-arrow-right text-[10px] ml-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Patient FAQ & Interactive Directions Card --}}
    <section class="py-16 sm:py-24 bg-[#F5F4F0] border-b border-stone-200/80">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
                {{-- FAQ Accordion --}}
                <div class="lg:col-span-7">
                    <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                        06 / Patient Questions
                    </div>
                    <h2 class="font-editorial text-3xl font-medium text-zinc-900 tracking-tight mt-2 mb-6">
                        Frequently asked questions
                    </h2>

                    <div class="space-y-3">
                        @php
                            $faqs = [
                                [
                                    'q' => 'How do I book my first antenatal clinic appointment?',
                                    'a' => 'Create a patient account using the Register Patient button to receive your MAWCH Medical Record Number, then sign into the Patient Portal and click Book Appointment to pick your preferred date and obstetrician.',
                                ],
                                [
                                    'q' => 'What should I bring for emergency labor or maternity admission?',
                                    'a' => 'Bring your MAWCH card or antenatal clinic booklet, any recent ultrasound or PCV results, SOCHEMA/NHIA ID (if enrolled), and personal delivery essentials. Emergency labor admissions are received 24/7 without prior appointment.',
                                ],
                                [
                                    'q' => 'When are childhood immunizations administered?',
                                    'a' => 'Routine childhood vaccines (BCG, Pentavalent, OPV, Measles, Yellow Fever) are administered Monday, Wednesday, and Friday from 08:00 to 14:30 at Pediatric Clinic 202. Completed doses are tracked in your Care Timeline.',
                                ],
                                [
                                    'q' => 'Can I print my prescriptions, appointment slips, and payment receipts?',
                                    'a' => 'Yes. Once signed in to the Patient Portal, you can open any appointment, prescription, or billing invoice and print an official Maryam Abacha Hospital letterhead document.',
                                ],
                            ];
                        @endphp
                        @foreach($faqs as $idx => $faq)
                            <details class="group bg-white border border-stone-200/90 rounded-xl overflow-hidden" @if($idx === 0) open @endif>
                                <summary class="px-5 py-4 flex items-center justify-between gap-4 cursor-pointer list-none font-semibold text-sm text-zinc-900 hover:bg-[#FAF9F6]">
                                    <span>{{ $faq['q'] }}</span>
                                    <i class="fa-solid fa-plus text-xs text-teal-700 group-open:rotate-45 transition-transform shrink-0"></i>
                                </summary>
                                <div class="px-5 pb-4 pt-1 text-xs text-stone-600 leading-relaxed border-t border-stone-100">
                                    {{ $faq['a'] }}
                                </div>
                            </details>
                        @endforeach
                    </div>
                </div>

                {{-- Location & Directions Card --}}
                <div class="lg:col-span-5">
                    <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden shadow-xs">
                        <div class="p-5 bg-[#FAF9F6] border-b border-stone-200 flex items-center justify-between">
                            <div>
                                <div class="text-xs font-semibold text-zinc-900">Hospital Location &amp; Directions</div>
                                <div class="text-[11px] text-stone-500 mt-0.5">Sultan Abubakar Way, Sokoto</div>
                            </div>
                            <span class="w-9 h-9 rounded-lg bg-[#0F1D1B] text-[#E5C278] flex items-center justify-center">
                                <i class="fa-solid fa-location-dot text-sm"></i>
                            </span>
                        </div>

                        {{-- Embedded Map Frame --}}
                        <div class="h-52 w-full bg-stone-100 border-b border-stone-200">
                            <iframe
                                title="Maryam Abacha Women and Children Hospital, Sokoto Map"
                                src="https://www.openstreetmap.org/export/embed.html?bbox=5.2150%2C13.0450%2C5.2650%2C13.0750&layer=mapnik&marker=13.0622%2C5.2339"
                                class="w-full h-full border-0"
                                loading="lazy">
                            </iframe>
                        </div>

                        <div class="p-5 space-y-3 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-stone-500">Ambulance &amp; Emergency</span>
                                <span class="tabular-nums-mono font-semibold text-rose-700">+234 800 000 0001</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-stone-500">Visiting Hours (Wards)</span>
                                <span class="tabular-nums-mono text-zinc-800">07:00–09:00 · 16:00–19:00</span>
                            </div>
                            <div class="pt-2">
                                <a href="https://www.openstreetmap.org/?mlat=13.0622&mlon=5.2339#map=15/13.0622/5.2339"
                                   target="_blank" rel="noopener"
                                   class="w-full py-2.5 px-4 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold flex items-center justify-center gap-2 transition-colors">
                                    <i class="fa-solid fa-diamond-turn-right text-[#E5C278]"></i>
                                    Open Directions in Maps
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer id="visit" class="bg-white border-t border-stone-200/90">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 pb-10 border-b border-stone-200/80">
                <div class="md:col-span-5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-[#0F1D1B] border border-[#D4A853]/40 text-[#E5C278] flex items-center justify-center shrink-0">
                            <i class="fa-solid fa-staff-snake text-sm"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-zinc-900">Maryam Abacha Women &amp; Children Hospital</div>
                            <div class="text-[10px] uppercase tracking-[0.14em] text-stone-500">Sokoto State · Nigeria</div>
                        </div>
                    </div>
                    <p class="text-xs text-stone-500 mt-4 leading-relaxed max-w-sm">
                        Delivering compassionate, evidence-based maternal, neonatal, and pediatric healthcare to families across Sokoto State and neighboring communities.
                    </p>
                </div>

                <div class="md:col-span-4 text-xs space-y-2.5 text-stone-600">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-zinc-900 mb-3">Clinic Hours &amp; Emergency</div>
                    <div class="flex justify-between gap-4">
                        <span>Maternity &amp; Pediatric Emergency</span>
                        <span class="tabular-nums-mono font-semibold text-teal-800">24/7 Open</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span>Antenatal &amp; Outpatient Clinics</span>
                        <span class="tabular-nums-mono text-zinc-800">08:00 – 17:00 WAT</span>
                    </div>
                    <div class="flex justify-between gap-4">
                        <span>Central Lab &amp; Dispensary</span>
                        <span class="tabular-nums-mono text-zinc-800">07:30 – 18:00 WAT</span>
                    </div>
                </div>

                <div class="md:col-span-3 text-xs space-y-2.5 text-stone-600">
                    <div class="text-[11px] font-semibold uppercase tracking-wider text-zinc-900 mb-3">Contact &amp; Location</div>
                    <div class="flex items-start gap-2">
                        <i class="fa-solid fa-location-dot text-teal-700 mt-0.5 w-3.5"></i>
                        <span>Sultan Abubakar Way, Sokoto, Sokoto State</span>
                    </div>
                    <div class="flex items-center gap-2 tabular-nums-mono">
                        <i class="fa-solid fa-phone text-teal-700 w-3.5"></i>
                        <span>+234 800 000 0001</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <i class="fa-regular fa-envelope text-teal-700 w-3.5"></i>
                        <span>records@mawch-sokoto.org</span>
                    </div>
                </div>
            </div>

            <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-stone-500">
                <div>&copy; {{ now()->year }} Maryam Abacha Women &amp; Children Hospital, Sokoto.</div>
                <div class="flex items-center gap-5">
                    <a href="{{ route('login', ['portal' => 'patient']) }}" class="hover:text-zinc-900">Patient Portal</a>
                    <a href="{{ route('login', ['portal' => 'doctor']) }}" class="hover:text-zinc-900">Physician Login</a>
                    <a href="{{ route('login', ['portal' => 'admin']) }}" class="hover:text-zinc-900">Admin</a>
                </div>
            </div>
        </div>
    </footer>

    {{-- Visitor Hours & Emergency Triage Slide-Over Popout --}}
    <x-slide-popout id="popout-visitor-guide"
                    title="Clinic Hours &amp; Emergency Triage"
                    subtitle="Maryam Abacha Women & Children Hospital, Sokoto"
                    badge="Visitor Guide">
        <div class="space-y-5 text-sm">
            <div class="p-4 rounded-xl bg-rose-50/80 border border-rose-200/80">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-rose-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-truck-medical"></i>
                    24/7 Emergency &amp; Labor Ward
                </div>
                <p class="text-xs text-rose-950 mt-1.5 leading-relaxed">
                    Maternity emergencies, active labor, and acute pediatric cases are received immediately at the main emergency entrance—day or night.
                </p>
                <div class="mt-2 tabular-nums-mono text-xs font-semibold text-rose-900">
                    Emergency Desk: +234 800 000 0001
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2.5">Weekly Clinic Schedule</div>
                <div class="divide-y divide-stone-200/80 border border-stone-200 rounded-lg text-xs">
                    <div class="px-3.5 py-2.5 flex justify-between">
                        <span class="font-medium text-zinc-800">Antenatal Booking &amp; Follow-Up</span>
                        <span class="tabular-nums-mono text-stone-600">Mon – Thu · 08:00–15:00</span>
                    </div>
                    <div class="px-3.5 py-2.5 flex justify-between">
                        <span class="font-medium text-zinc-800">Pediatric Outpatient &amp; Immunization</span>
                        <span class="tabular-nums-mono text-stone-600">Mon – Sat · 08:00–17:00</span>
                    </div>
                    <div class="px-3.5 py-2.5 flex justify-between">
                        <span class="font-medium text-zinc-800">Postnatal &amp; Family Planning</span>
                        <span class="tabular-nums-mono text-stone-600">Tue &amp; Fri · 09:00–15:00</span>
                    </div>
                    <div class="px-3.5 py-2.5 flex justify-between">
                        <span class="font-medium text-zinc-800">Laboratory &amp; Pharmacy</span>
                        <span class="tabular-nums-mono text-stone-600">Mon – Sat · 07:30–18:00</span>
                    </div>
                </div>
            </div>

            <div class="p-4 rounded-xl bg-[#F5F4F0] border border-stone-200 text-xs space-y-1.5">
                <div class="font-semibold text-zinc-900">First-Time Visit Checklist</div>
                <p class="text-stone-600 leading-relaxed">
                    Bring your <span class="tabular-nums-mono font-medium text-zinc-800">MAWCH</span> card or register online beforehand, along with your SOCHEMA / NHIA ID if enrolled and any previous antenatal or immunization cards.
                </p>
            </div>
        </div>

        <x-slot:footer>
            <a href="{{ route('register') }}"
               class="px-4 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold">
                Register Patient Online
            </a>
            <button type="button" data-close-popout="popout-visitor-guide"
                    class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Close
            </button>
        </x-slot:footer>
    </x-slide-popout>

    <script>
        function toggleLandingMenu(force) {
            const menu = document.getElementById('landing-mobile-menu');
            const icon = document.getElementById('landing-menu-icon');
            if (!menu || !icon) return;
            const willOpen = typeof force === 'boolean' ? force : menu.classList.contains('hidden');
            menu.classList.toggle('hidden', !willOpen);
            icon.className = willOpen ? 'fa-solid fa-xmark text-sm' : 'fa-solid fa-bars text-sm';
        }
    </script>
</body>
</html>
