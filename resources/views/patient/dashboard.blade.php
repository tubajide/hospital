@extends('layouts.app')

@section('title', 'Health Overview')
@section('page_title', 'Health Overview')
@section('page_subtitle', 'Medical Record ' . ($patient->patientProfile?->mrn ?? '') . ' · Maryam Abacha Women & Children Hospital, Sokoto')

@section('header_actions')
    <button type="button"
            data-open-popout="popout-book-appointment"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold transition-colors cursor-pointer">
        <i class="fa-regular fa-calendar-plus text-[11px] text-[#E5C278]"></i>
        <span>Book Appointment</span>
    </button>
@endsection

@section('content')
    {{-- Patient Welcome & Chart Banner --}}
    @php $nextVisit = $upcomingAppointments->first(); @endphp
    <div class="relative overflow-hidden rounded-xl bg-[#0F1D1B] text-stone-200 border border-teal-950 p-6 sm:p-7 mb-6">
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#E5C278] tabular-nums-mono">
                    <i class="fa-solid fa-id-card-clip text-[11px]"></i>
                    {{ $patient->patientProfile?->mrn }} · Blood Group {{ $patient->patientProfile?->blood_group ?? 'Unlisted' }}
                </div>
                <h2 class="text-xl sm:text-2xl font-semibold text-white tracking-tight mt-1.5">
                    Welcome back, {{ $patient->name }}
                </h2>
                <p class="text-xs sm:text-sm text-stone-300/90 mt-1">
                    @if($nextVisit)
                        Your next visit is with <span class="text-white font-medium">{{ $nextVisit->doctor->name }}</span> on <span class="text-[#E5C278] tabular-nums-mono font-medium">{{ $nextVisit->scheduled_at->format('M j, Y · g:i A') }}</span>.
                    @else
                        You have no upcoming clinic appointments scheduled. Request a visit with your care team anytime.
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('patient.doctors') }}"
                   class="px-3.5 py-2 rounded-lg bg-white/[0.08] hover:bg-white/[0.14] border border-white/10 text-xs font-semibold text-white transition-colors inline-flex items-center gap-2">
                    <i class="fa-solid fa-stethoscope text-teal-300 text-[11px]"></i>
                    Browse Doctors
                </a>
                <button type="button" data-open-popout="popout-book-appointment"
                        class="px-3.5 py-2 rounded-lg bg-[#E5C278] hover:bg-[#d8b466] text-[#0F1D1B] text-xs font-semibold transition-colors inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-regular fa-calendar-plus text-[11px]"></i>
                    Book Appointment
                </button>
            </div>
        </div>
    </div>

    {{-- Latest Recorded Vitals Strip --}}
    <div class="mb-6">
        <div class="flex items-center justify-between mb-2.5">
            <h3 class="text-xs font-semibold uppercase tracking-wider text-stone-500">Latest Recorded Vitals</h3>
            @if($latestRecord)
                <span class="tabular-nums-mono text-[11px] text-stone-500">
                    Recorded {{ $latestRecord->recorded_at->format('M j, Y') }} · {{ $latestRecord->doctor->name }}
                </span>
            @endif
        </div>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5">
            <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-stone-500">Blood Pressure</span>
                    <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-800 flex items-center justify-center">
                        <i class="fa-solid fa-gauge-high text-sm"></i>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $latestRecord?->blood_pressure ?? '—' }}</span>
                    <span class="text-xs text-stone-400">mmHg</span>
                </div>
                <div class="text-[11px] text-stone-400 mt-1">Clinic cuff reading</div>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-rose-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-stone-500">Heart Rate</span>
                    <span class="w-8 h-8 rounded-lg bg-rose-50 text-rose-700 flex items-center justify-center">
                        <i class="fa-solid fa-heart-pulse text-sm"></i>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $latestRecord?->heart_rate ?? '—' }}</span>
                    <span class="text-xs text-stone-400">bpm</span>
                </div>
                <div class="text-[11px] text-stone-400 mt-1">Resting pulse</div>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-sky-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-stone-500">Oxygen (SpO2)</span>
                    <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-800 flex items-center justify-center">
                        <i class="fa-solid fa-lungs text-sm"></i>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $latestRecord?->spo2 ? $latestRecord->spo2 . '%' : '—' }}</span>
                    <span class="text-xs text-stone-400">room air</span>
                </div>
                <div class="text-[11px] text-stone-400 mt-1">Target 95–100%</div>
            </div>

            <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-amber-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="text-xs font-medium text-stone-500">Body Temp</span>
                    <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                        <i class="fa-solid fa-temperature-half text-sm"></i>
                    </span>
                </div>
                <div class="mt-3 flex items-baseline gap-1.5">
                    <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $latestRecord?->temperature ?? '—' }}</span>
                    <span class="text-xs text-stone-400">°C</span>
                </div>
                <div class="text-[11px] text-stone-400 mt-1">Normal 36.1–37.2 °C</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Left 2 Columns: Upcoming Visits + Recent Records --}}
        <div class="xl:col-span-2 space-y-6">
            {{-- Upcoming Appointments --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Upcoming Appointments</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Your scheduled clinic and antenatal visits.</p>
                    </div>
                    <a href="{{ route('patient.appointments') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-800 hover:text-teal-950">
                        Manage All <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                @if($upcomingAppointments->isEmpty())
                    <div class="p-10 text-center">
                        <i class="fa-regular fa-calendar text-xl text-stone-300 mb-2 block"></i>
                        <p class="text-sm text-stone-500">You have no upcoming appointments scheduled.</p>
                        <button type="button" data-open-popout="popout-book-appointment"
                                class="mt-3 px-4 py-2 rounded-lg bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">
                            Book a Visit
                        </button>
                    </div>
                @else
                    <div class="divide-y divide-stone-100">
                        @foreach($upcomingAppointments as $apt)
                            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 hover:bg-[#FAF9F6] transition-colors">
                                <div class="flex items-start gap-3.5">
                                    <div class="w-13 h-13 rounded-lg bg-[#F4F3EF] border border-stone-200 flex flex-col items-center justify-center shrink-0">
                                        <span class="text-[10px] uppercase font-semibold text-teal-800">{{ $apt->scheduled_at->format('M') }}</span>
                                        <span class="tabular-nums-mono text-base font-bold text-zinc-900 leading-none mt-0.5">{{ $apt->scheduled_at->format('d') }}</span>
                                    </div>
                                    <div>
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="text-sm font-semibold text-zinc-900">{{ $apt->doctor->name }}</span>
                                            <x-status-badge :status="$apt->visit_type" />
                                        </div>
                                        <div class="text-xs text-stone-500 mt-0.5">
                                            {{ $apt->doctor->doctorProfile?->specialty }} · {{ $apt->room_number ?? 'Outpatient Clinic' }}
                                        </div>
                                        <div class="tabular-nums-mono text-xs text-zinc-700 mt-1">
                                            <i class="fa-regular fa-clock text-teal-700 mr-1"></i>
                                            {{ $apt->scheduled_at->format('l, g:i A') }}
                                        </div>
                                    </div>
                                </div>
                                <div class="flex items-center gap-2 shrink-0 self-end sm:self-center">
                                    <x-status-badge :status="$apt->status" />
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Recent Records --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Recent Visit Summaries &amp; Labs</h3>
                    <a href="{{ route('patient.records') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-800 hover:text-teal-950">
                        All Records <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($recentRecords as $rec)
                        <div class="px-5 py-4 hover:bg-[#FAF9F6] transition-colors">
                            <div class="flex items-center justify-between gap-2">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <x-status-badge :status="$rec->record_type" />
                                    <span class="text-xs font-semibold text-zinc-900">{{ $rec->diagnosis }}</span>
                                </div>
                                <span class="tabular-nums-mono text-[11px] text-stone-400 shrink-0">{{ $rec->recorded_at->format('M j, Y') }}</span>
                            </div>
                            <p class="text-xs text-stone-600 mt-1.5 line-clamp-2 leading-relaxed">{{ $rec->treatment_plan }}</p>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">No medical records on file yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Active Prescriptions & Allergies Card --}}
        <div class="space-y-6">
            {{-- Active Medications --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Active Medications</h3>
                    <a href="{{ route('patient.prescriptions') }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">View All</a>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($activePrescriptions as $rx)
                        <div class="p-4 flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg bg-teal-50 text-teal-800 flex items-center justify-center shrink-0 mt-0.5">
                                <i class="fa-solid fa-pills text-xs"></i>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-2">
                                    <div class="text-sm font-semibold text-zinc-900 truncate">{{ $rx->medication_name }}</div>
                                    <x-status-badge :status="$rx->status" />
                                </div>
                                <div class="text-xs text-stone-500 mt-0.5">{{ $rx->dosage }} · {{ $rx->frequency }}</div>
                                <div class="mt-1.5 tabular-nums-mono text-[10.5px] text-stone-400">
                                    {{ $rx->rx_number }} · {{ $rx->doctor->name }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">No active prescriptions.</div>
                    @endforelse
                </div>
            </div>

            {{-- Clinical Alert Summary --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-3.5 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <span class="text-xs font-semibold uppercase tracking-wider text-stone-500">Chart &amp; Emergency Info</span>
                    <a href="{{ route('patient.profile') }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">Edit</a>
                </div>
                <div class="p-5 space-y-3.5">
                    <div class="p-3 rounded-lg bg-rose-50/70 border border-rose-200/70">
                        <div class="text-[10.5px] font-semibold uppercase tracking-wider text-rose-800 flex items-center gap-1.5">
                            <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                            Known Allergies
                        </div>
                        <div class="text-xs font-medium text-rose-950 mt-1">
                            {{ $patient->patientProfile?->allergies ?? 'None recorded' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] text-stone-400">Health Scheme / Insurance</div>
                        <div class="text-xs font-medium text-zinc-800 mt-0.5">
                            {{ $patient->patientProfile?->insurance_provider ?? 'Not listed' }}
                        </div>
                    </div>
                    <div>
                        <div class="text-[11px] text-stone-400">Emergency Contact</div>
                        <div class="text-xs font-medium text-zinc-800 mt-0.5">
                            {{ $patient->patientProfile?->emergency_contact_name ?? 'Not listed' }}
                        </div>
                        <div class="tabular-nums-mono text-[11px] text-stone-500">
                            {{ $patient->patientProfile?->emergency_contact_phone ?? '' }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('popouts')
    @include('patient.partials.book-popout')
@endpush
