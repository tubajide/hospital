@extends('layouts.app')

@section('title', 'Hospital Administration')
@section('page_title', 'Hospital Overview')
@section('page_subtitle', 'Maryam Abacha Women & Children Hospital, Sokoto — Operations Command')

@section('header_actions')
    <a href="{{ route('admin.doctors') }}"
       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-zinc-800 transition-colors">
        <i class="fa-solid fa-user-doctor text-teal-700"></i>
        <span>Doctors</span>
    </a>
    <a href="{{ route('admin.users') }}"
       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold transition-colors">
        <i class="fa-solid fa-users-gear text-[11px] text-[#E5C278]"></i>
        <span>User Accounts</span>
    </a>
@endsection

@section('content')
    {{-- Executive Hospital Banner --}}
    <div class="relative overflow-hidden rounded-xl bg-[#0F1D1B] text-stone-200 border border-teal-950 p-6 sm:p-7 mb-6">
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#E5C278]">
                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                    Hospital Command · Sokoto
                </div>
                <h2 class="text-xl sm:text-2xl font-semibold text-white tracking-tight mt-1.5">
                    Maryam Abacha Women &amp; Children Hospital
                </h2>
                <p class="text-xs sm:text-sm text-stone-300/90 mt-1 max-w-2xl">
                    Signed in as <span class="text-white font-medium">{{ Auth::user()->name }}</span>. Monitoring {{ $stats['total_doctors'] }} attending physicians, {{ $stats['total_patients'] }} registered patient charts, and {{ $stats['today_appointments'] }} visits scheduled today.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.export', 'appointments') }}"
                   class="px-3 py-2 rounded-lg bg-white/[0.08] hover:bg-white/[0.14] border border-white/10 text-xs font-semibold text-white transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-file-csv text-teal-300 text-[11px]"></i>
                    Appointments CSV
                </a>
                <a href="{{ route('admin.export', 'patients') }}"
                   class="px-3 py-2 rounded-lg bg-white/[0.08] hover:bg-white/[0.14] border border-white/10 text-xs font-semibold text-white transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-file-csv text-teal-300 text-[11px]"></i>
                    Patients CSV
                </a>
                <a href="{{ route('admin.billing') }}"
                   class="px-3.5 py-2 rounded-lg bg-[#E5C278] hover:bg-[#d8b466] text-[#0F1D1B] text-xs font-semibold transition-colors inline-flex items-center gap-1.5">
                    <i class="fa-solid fa-file-invoice-dollar text-[11px]"></i>
                    Billing &amp; Claims
                </a>
            </div>
        </div>
    </div>

    {{-- Hospital KPI Strip --}}
    <div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3.5 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">Physicians</span>
                <span class="w-7 h-7 rounded-md bg-teal-50 text-teal-800 flex items-center justify-center">
                    <i class="fa-solid fa-user-doctor text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['total_doctors'] }}</div>
            <div class="text-[11px] text-stone-400 mt-0.5">Active roster</div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">Patients</span>
                <span class="w-7 h-7 rounded-md bg-emerald-50 text-emerald-800 flex items-center justify-center">
                    <i class="fa-solid fa-hospital-user text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['total_patients'] }}</div>
            <div class="text-[11px] text-stone-400 mt-0.5">MAWCH charts</div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">Today's Visits</span>
                <span class="w-7 h-7 rounded-md bg-sky-50 text-sky-800 flex items-center justify-center">
                    <i class="fa-regular fa-calendar-check text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['today_appointments'] }}</div>
            <div class="text-[11px] text-stone-400 mt-0.5">Outpatient queue</div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-amber-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">Pending Triage</span>
                <span class="w-7 h-7 rounded-md bg-amber-50 text-amber-700 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-amber-800 tabular-nums-mono">{{ $stats['pending_appointments'] }}</div>
            <div class="text-[11px] text-amber-700/80 mt-0.5">Awaiting confirmation</div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">Active Rx</span>
                <span class="w-7 h-7 rounded-md bg-teal-50 text-teal-800 flex items-center justify-center">
                    <i class="fa-solid fa-prescription-bottle-medical text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['active_prescriptions'] }}</div>
            <div class="text-[11px] text-stone-400 mt-0.5">Pharmacy orders</div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-[11px] font-medium text-stone-500">EHR Records</span>
                <span class="w-7 h-7 rounded-md bg-stone-100 text-zinc-700 flex items-center justify-center">
                    <i class="fa-solid fa-file-medical text-xs"></i>
                </span>
            </div>
            <div class="mt-3 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['total_records'] }}</div>
            <div class="text-[11px] text-stone-400 mt-0.5">Logged encounters</div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Left 2 Columns: Hospital-Wide Appointments --}}
        <div class="xl:col-span-2 bg-white border border-stone-200/90 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between bg-[#FAF9F6]">
                <div>
                    <h3 class="text-sm font-semibold text-zinc-900">Hospital-Wide Appointment Activity</h3>
                    <p class="text-xs text-stone-500 mt-0.5">Latest maternity, pediatric, and outpatient consultations.</p>
                </div>
                <a href="{{ route('admin.appointments') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-800 hover:text-teal-950">
                    All Visits <i class="fa-solid fa-arrow-right text-[10px]"></i>
                </a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-stone-200 bg-white text-[10.5px] font-semibold uppercase tracking-wider text-stone-400">
                            <th class="py-3 px-5">Encounter</th>
                            <th class="py-3 px-4">Patient</th>
                            <th class="py-3 px-4">Attending Physician</th>
                            <th class="py-3 px-5 text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100 text-xs">
                        @forelse($recentAppointments as $apt)
                            <tr class="hover:bg-[#FAF9F6] transition-colors">
                                <td class="py-3.5 px-5 whitespace-nowrap">
                                    <div class="tabular-nums-mono font-semibold text-teal-800">{{ $apt->appointment_code }}</div>
                                    <div class="tabular-nums-mono text-[11px] text-stone-500 mt-0.5">{{ $apt->scheduled_at->format('M j · H:i') }}</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2.5">
                                        <div class="w-7 h-7 rounded-md bg-stone-100 border border-stone-200 flex items-center justify-center text-[10px] font-semibold text-zinc-700 shrink-0">
                                            {{ $apt->patient->initials() }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-zinc-900">{{ $apt->patient->name }}</div>
                                            <div class="tabular-nums-mono text-[10.5px] text-stone-500">{{ $apt->patient->patientProfile?->mrn }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <div class="font-medium text-zinc-800">{{ $apt->doctor->name }}</div>
                                    <div class="text-[11px] text-stone-500">{{ $apt->doctor->doctorProfile?->department }}</div>
                                </td>
                                <td class="py-3.5 px-5 whitespace-nowrap text-right">
                                    <x-status-badge :status="$apt->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-10 text-center text-stone-500">No appointments recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Right Column: Department Staffing & Physician Duty Roster --}}
        <div class="space-y-6">
            @php $maxStaff = max(1, (int) $departments->max('staff_count')); @endphp
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Clinical Units &amp; Staffing</h3>
                    <span class="tabular-nums-mono text-[11px] font-medium text-stone-500">{{ $departments->count() }} units</span>
                </div>
                <div class="p-5 space-y-4">
                    @foreach($departments as $dept)
                        @php $pct = round(($dept->staff_count / $maxStaff) * 100); @endphp
                        <div>
                            <div class="flex items-center justify-between text-xs mb-1.5">
                                <span class="font-medium text-zinc-800">{{ $dept->department }}</span>
                                <span class="tabular-nums-mono font-semibold text-teal-800">{{ $dept->staff_count }}</span>
                            </div>
                            <div class="w-full h-1.5 rounded-full bg-stone-100 overflow-hidden">
                                <div class="h-full rounded-full bg-teal-700" style="width: {{ $pct }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Live Physician Duty Roster</h3>
                    <a href="{{ route('admin.doctors') }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">Manage</a>
                </div>
                <div class="divide-y divide-stone-100">
                    @foreach($doctors as $doc)
                        <div class="px-5 py-3.5 flex items-center justify-between gap-3 hover:bg-[#FAF9F6] transition-colors">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#0F1D1B] text-[#E5C278] flex items-center justify-center text-[11px] font-semibold shrink-0">
                                    {{ $doc->initials() }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-zinc-900 truncate">{{ $doc->name }}</div>
                                    <div class="text-[11px] text-stone-500 truncate">{{ $doc->doctorProfile?->specialty }}</div>
                                </div>
                            </div>
                            <x-status-badge :status="$doc->doctorProfile?->status ?? 'available'" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
