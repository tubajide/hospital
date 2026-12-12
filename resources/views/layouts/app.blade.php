<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Clinical Portal') — Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F4F3EF] text-zinc-900 antialiased selection:bg-teal-900 selection:text-white">
    @php
        $user = Auth::user();
        $isAdmin = $user->isAdmin();
        $isDoctor = $user->isDoctor();
        $userNotifications = \App\Models\HospitalNotification::where('user_id', $user->id)->latest()->limit(10)->get();
        $unreadCount = $userNotifications->where('is_read', false)->count();

        if ($isAdmin) {
            $portalLabel = 'Admin Portal';
            $navGroups = [
                'Operations' => [
                    ['route' => 'admin.dashboard', 'label' => 'Hospital Overview', 'icon' => 'fa-solid fa-chart-pie'],
                    ['route' => 'admin.appointments', 'label' => 'All Appointments', 'icon' => 'fa-regular fa-calendar-check'],
                    ['route' => 'admin.wards', 'label' => 'Wards & Beds', 'icon' => 'fa-solid fa-bed-pulse'],
                    ['route' => 'admin.billing', 'label' => 'Billing & Claims', 'icon' => 'fa-solid fa-file-invoice-dollar'],
                    ['route' => 'admin.pharmacy', 'label' => 'Pharmacy Stock', 'icon' => 'fa-solid fa-capsules'],
                ],
                'Directory & Notices' => [
                    ['route' => 'admin.doctors', 'label' => 'Doctors & Staff', 'icon' => 'fa-solid fa-user-doctor'],
                    ['route' => 'admin.patients', 'label' => 'Patient Registry', 'icon' => 'fa-solid fa-hospital-user'],
                    ['route' => 'admin.records', 'label' => 'Records & Rx Audit', 'icon' => 'fa-solid fa-file-medical'],
                    ['route' => 'admin.announcements', 'label' => 'Announcements', 'icon' => 'fa-solid fa-bullhorn'],
                    ['route' => 'admin.users', 'label' => 'User Accounts', 'icon' => 'fa-solid fa-users-gear'],
                ],
            ];
        } elseif ($isDoctor) {
            $portalLabel = 'Physician Portal';
            $navGroups = [
                'Clinical Desk' => [
                    ['route' => 'doctor.dashboard', 'label' => 'Clinical Overview', 'icon' => 'fa-solid fa-table-columns'],
                    ['route' => 'doctor.appointments', 'label' => 'Appointments & Queue', 'icon' => 'fa-regular fa-calendar-check'],
                    ['route' => 'doctor.patients', 'label' => 'Patient Directory', 'icon' => 'fa-solid fa-hospital-user'],
                    ['route' => 'doctor.milestones', 'label' => 'Antenatal & Vaccines', 'icon' => 'fa-solid fa-baby-carriage'],
                ],
                'Orders & Wards' => [
                    ['route' => 'doctor.labs', 'label' => 'Lab & Imaging Orders', 'icon' => 'fa-solid fa-microscope'],
                    ['route' => 'doctor.prescriptions', 'label' => 'Prescriptions (Rx)', 'icon' => 'fa-solid fa-prescription-bottle-medical'],
                    ['route' => 'doctor.records', 'label' => 'Clinical Records', 'icon' => 'fa-solid fa-file-medical'],
                    ['route' => 'doctor.wards', 'label' => 'Ward Admissions', 'icon' => 'fa-solid fa-bed-pulse'],
                    ['route' => 'doctor.profile', 'label' => 'Duty & Profile', 'icon' => 'fa-solid fa-user-doctor'],
                ],
            ];
        } else {
            $portalLabel = 'Patient Portal';
            $navGroups = [
                'My Care' => [
                    ['route' => 'patient.dashboard', 'label' => 'Health Overview', 'icon' => 'fa-solid fa-heart-pulse'],
                    ['route' => 'patient.appointments', 'label' => 'My Appointments', 'icon' => 'fa-regular fa-calendar'],
                    ['route' => 'patient.timeline', 'label' => 'Care Timeline & Labs', 'icon' => 'fa-solid fa-timeline'],
                    ['route' => 'patient.doctors', 'label' => 'Care Team & Doctors', 'icon' => 'fa-solid fa-stethoscope'],
                ],
                'Records & Billing' => [
                    ['route' => 'patient.prescriptions', 'label' => 'Prescriptions', 'icon' => 'fa-solid fa-pills'],
                    ['route' => 'patient.records', 'label' => 'Medical Records', 'icon' => 'fa-solid fa-notes-medical'],
                    ['route' => 'patient.billing', 'label' => 'Billing & Receipts', 'icon' => 'fa-solid fa-receipt'],
                    ['route' => 'patient.profile', 'label' => 'Profile & Emergency', 'icon' => 'fa-regular fa-id-card'],
                ],
            ];
        }
    @endphp

    <div class="min-h-screen flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div id="sidebar-backdrop"
             onclick="closeMobileSidebar()"
             class="fixed inset-0 z-40 bg-zinc-950/50 backdrop-blur-[2px] hidden opacity-0 transition-opacity duration-200 lg:hidden">
        </div>

        {{-- Refined Architectural Sidebar (Fixed on desktop, slide-in drawer on mobile) --}}
        <aside id="app-sidebar"
               class="fixed inset-y-0 left-0 z-50 w-[268px] h-screen bg-[#0F1D1B] text-stone-200 flex flex-col transform -translate-x-full transition-transform duration-200 ease-out lg:translate-x-0 border-r border-white/[0.08] shadow-xl lg:shadow-none">

            {{-- Institutional Brand Header --}}
            <div class="px-5 pt-5 pb-4 border-b border-white/[0.07]">
                <div class="flex items-center justify-between gap-2">
                    <a href="{{ route($user->dashboardRoute()) }}" class="flex items-center gap-3 min-w-0 group">
                        <div class="w-9 h-9 rounded-lg bg-[#19302C] border border-[#D4A853]/35 flex items-center justify-center text-[#E5C278] shadow-inner shrink-0 group-hover:border-[#E5C278]/60 transition-colors">
                            <i class="fa-solid fa-staff-snake text-sm"></i>
                        </div>
                        <div class="leading-tight min-w-0">
                            <div class="text-[13.5px] font-semibold tracking-tight text-white truncate">Maryam Abacha</div>
                            <div class="text-[10px] uppercase tracking-[0.13em] text-stone-400 font-medium truncate mt-0.5">
                                Women &amp; Children · Sokoto
                            </div>
                        </div>
                    </a>
                    <button type="button"
                            onclick="closeMobileSidebar()"
                            class="lg:hidden w-8 h-8 rounded-md text-stone-400 hover:text-white hover:bg-white/10 flex items-center justify-center shrink-0 cursor-pointer"
                            aria-label="Close navigation">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                {{-- Role Context Pill Card --}}
                <div class="mt-4 p-3 rounded-lg bg-[#162724] border border-white/[0.07]">
                    @if($isAdmin)
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-[#E5C278]">{{ $portalLabel }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] text-emerald-300 font-medium">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                                Live
                            </span>
                        </div>
                        <div class="mt-1.5 tabular-nums-mono text-[11px] text-stone-300 flex items-center justify-between">
                            <span>MAWCH-HQ</span>
                            <span class="text-stone-400">Sokoto State</span>
                        </div>
                    @elseif($isDoctor)
                        @php
                            $dutyStatus = $user->doctorProfile?->status ?? 'available';
                            $dutyDot = match($dutyStatus) {
                                'available' => 'bg-emerald-400',
                                'in_consultation' => 'bg-amber-400',
                                'on_rounds' => 'bg-sky-400',
                                default => 'bg-stone-400',
                            };
                        @endphp
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-[#E5C278]">{{ $portalLabel }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[11px] text-stone-200 font-medium capitalize shrink-0">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dutyDot }}"></span>
                                {{ str_replace('_', ' ', $dutyStatus) }}
                            </span>
                        </div>
                        <div class="mt-1.5 text-[11px] text-stone-300 truncate">{{ $user->doctorProfile?->department }}</div>
                        <div class="mt-0.5 tabular-nums-mono text-[10.5px] text-teal-300/85 truncate">
                            {{ $user->doctorProfile?->license_number }} · {{ $user->doctorProfile?->room_number }}
                        </div>
                    @else
                        <div class="flex items-center justify-between">
                            <span class="text-[10px] font-semibold uppercase tracking-[0.12em] text-[#E5C278]">{{ $portalLabel }}</span>
                            <span class="tabular-nums-mono text-[11px] font-semibold text-teal-300">{{ $user->patientProfile?->mrn ?? 'MAWCH-NEW' }}</span>
                        </div>
                        <div class="mt-2 pt-2 border-t border-white/[0.06] flex items-center justify-between text-[11px]">
                            <span class="text-stone-400">Blood Group</span>
                            <span class="tabular-nums-mono font-semibold text-white bg-white/[0.08] px-2 py-0.5 rounded">
                                {{ $user->patientProfile?->blood_group ?? 'Not set' }}
                            </span>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Grouped Navigation --}}
            <nav class="flex-1 px-3 py-4 space-y-5 overflow-y-auto" aria-label="Main navigation">
                @foreach($navGroups as $groupLabel => $items)
                    <div>
                        <div class="px-3 pb-2 text-[10px] font-semibold uppercase tracking-[0.15em] text-stone-500">
                            {{ $groupLabel }}
                        </div>
                        <div class="space-y-1">
                            @foreach($items as $item)
                                @php $active = request()->routeIs($item['route']); @endphp
                                <a href="{{ route($item['route']) }}"
                                   class="relative flex items-center gap-3 px-3 py-2 rounded-lg text-[13px] font-medium transition-all duration-150 group {{ $active ? 'bg-[#19302C] text-white shadow-xs ring-1 ring-teal-400/20' : 'text-stone-300/90 hover:text-white hover:bg-white/[0.05]' }}">
                                    @if($active)
                                        <span class="absolute left-0 top-2 bottom-2 w-[3px] rounded-r-full bg-[#E5C278]"></span>
                                    @endif
                                    <span class="w-7 h-7 rounded-md flex items-center justify-center shrink-0 transition-colors {{ $active ? 'bg-teal-500/20 text-teal-300' : 'bg-white/[0.04] text-stone-400 group-hover:text-stone-200 group-hover:bg-white/[0.08]' }}">
                                        <i class="{{ $item['icon'] }} text-[12px]"></i>
                                    </span>
                                    <span class="truncate">{{ $item['label'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>

            {{-- User Footer & Logout --}}
            <div class="p-3.5 border-t border-white/[0.07] bg-[#0B1614]">
                <div class="flex items-center gap-3 px-2 py-1.5 mb-2.5">
                    <div class="w-9 h-9 rounded-lg bg-[#1A3430] border border-teal-400/25 flex items-center justify-center text-xs font-semibold text-teal-100 shrink-0">
                        {{ $user->initials() }}
                    </div>
                    <div class="min-w-0 flex-1">
                        <div class="text-[13px] font-semibold text-white truncate">{{ $user->name }}</div>
                        <div class="text-[11px] text-stone-400 truncate">{{ $user->email }}</div>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-lg text-xs font-medium text-stone-300 hover:text-white bg-white/[0.05] hover:bg-rose-950/60 hover:border-rose-400/30 border border-white/[0.08] transition-colors cursor-pointer">
                        <i class="fa-solid fa-arrow-right-from-bracket text-[11px]"></i>
                        <span>Sign Out</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main Content Column --}}
        <div class="flex-1 flex flex-col min-w-0 lg:pl-[268px]">
            {{-- Top Bar --}}
            <header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur-sm border-b border-stone-200/90 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            onclick="openMobileSidebar()"
                            class="lg:hidden w-9 h-9 rounded-lg border border-stone-200 bg-white text-zinc-700 hover:bg-stone-50 flex items-center justify-center shrink-0 cursor-pointer"
                            aria-label="Open navigation">
                        <i class="fa-solid fa-bars text-sm"></i>
                    </button>
                    <div class="min-w-0">
                        <h1 class="text-[16px] sm:text-[17px] font-semibold tracking-tight text-zinc-900 truncate">
                            @yield('page_title', 'Dashboard')
                        </h1>
                        @hasSection('page_subtitle')
                            <p class="hidden sm:block text-xs text-stone-500 truncate">@yield('page_subtitle')</p>
                        @endif
                    </div>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <span class="hidden md:inline-flex items-center gap-1.5 text-xs text-stone-600 tabular-nums-mono bg-[#F4F3EF] border border-stone-200/90 px-2.5 py-1.5 rounded-md">
                        <i class="fa-regular fa-calendar text-[11px] text-teal-700"></i>
                        {{ now()->format('D, M j, Y') }}
                    </span>
                    <button type="button"
                            data-open-popout="popout-notifications"
                            class="relative w-9 h-9 rounded-lg border border-stone-200 bg-white hover:bg-stone-50 text-zinc-700 flex items-center justify-center cursor-pointer"
                            aria-label="Open notifications">
                        <i class="fa-regular fa-bell text-sm"></i>
                        @if($unreadCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-rose-600 text-white text-[10px] font-bold tabular-nums-mono flex items-center justify-center">
                                {{ $unreadCount }}
                            </span>
                        @endif
                    </button>
                    @yield('header_actions')
                </div>
            </header>

            {{-- Flash Messages --}}
            <div class="px-4 sm:px-6 lg:px-8 pt-4 space-y-2 empty:hidden">
                @if(session('success'))
                    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-circle-check text-emerald-700"></i>
                            <span>{{ session('success') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700/70 hover:text-emerald-900 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-sm shadow-2xs">
                        <div class="flex items-center gap-2.5">
                            <i class="fa-solid fa-triangle-exclamation text-rose-700"></i>
                            <span>{{ session('error') }}</span>
                        </div>
                        <button type="button" onclick="this.parentElement.remove()" class="text-rose-700/70 hover:text-rose-900 cursor-pointer">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                @endif

                @if($errors->any())
                    <div class="px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-sm">
                        <div class="font-medium flex items-center gap-2 mb-1">
                            <i class="fa-solid fa-circle-exclamation text-rose-700"></i>
                            <span>Please review the highlighted fields:</span>
                        </div>
                        <ul class="list-disc list-inside text-xs space-y-0.5 text-rose-800">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            {{-- Page Content --}}
            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6">
                @yield('content')
            </main>

            {{-- Footer --}}
            <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-stone-200/80 text-xs text-stone-500 flex flex-col sm:flex-row items-center justify-between gap-2 bg-white/50">
                <div>Maryam Abacha Women &amp; Children Hospital, Sokoto · Clinical Information System</div>
                <div class="tabular-nums-mono text-[11px] text-stone-400">Sokoto State Ministry of Health</div>
            </footer>
        </div>
    </div>

    {{-- Notifications Slide-Over Popout --}}
    <x-slide-popout id="popout-notifications"
                    title="Notifications &amp; Clinical Alerts"
                    subtitle="Appointment updates, lab results, refill approvals, and billing notices."
                    badge="Inbox">
        <div class="space-y-2.5">
            @forelse($userNotifications as $notif)
                <div class="p-3.5 rounded-lg border {{ $notif->is_read ? 'bg-white border-stone-200' : 'bg-teal-50/50 border-teal-200/80' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div class="text-xs font-semibold text-zinc-900">{{ $notif->title }}</div>
                        @if(! $notif->is_read)
                            <span class="w-2 h-2 rounded-full bg-teal-600 shrink-0 mt-1"></span>
                        @endif
                    </div>
                    <p class="text-xs text-stone-600 mt-1 leading-relaxed">{{ $notif->message }}</p>
                    <div class="tabular-nums-mono text-[10px] text-stone-400 mt-1.5">{{ $notif->created_at->diffForHumans() }}</div>
                </div>
            @empty
                <div class="py-10 text-center text-xs text-stone-500">
                    <i class="fa-regular fa-bell-slash text-lg text-stone-300 mb-2 block"></i>
                    No notifications yet.
                </div>
            @endforelse
        </div>

        <x-slot:footer>
            @if($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read') }}">
                    @csrf
                    <button type="submit" class="px-3.5 py-2 rounded-lg bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">
                        Mark All Read
                    </button>
                </form>
            @endif
            <button type="button" data-close-popout="popout-notifications"
                    class="px-3.5 py-2 rounded-lg border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Close
            </button>
        </x-slot:footer>
    </x-slide-popout>

    {{-- Slide-Over Popouts Stack --}}
    @stack('popouts')
    @stack('scripts')
</body>
</html>
