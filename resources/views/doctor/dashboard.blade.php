@extends('layouts.app')

@section('title', 'Physician Overview')
@section('page_title', 'Clinical Overview')
@section('page_subtitle', $doctor->doctorProfile?->specialty . ' · ' . $doctor->doctorProfile?->room_number)

@section('header_actions')
    <button type="button"
            data-open-popout="popout-new-record"
            class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-zinc-800 transition-colors cursor-pointer">
        <i class="fa-solid fa-heart-pulse text-teal-700"></i>
        <span>Log Vitals</span>
    </button>
    <button type="button"
            data-open-popout="popout-new-rx"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold transition-colors cursor-pointer">
        <i class="fa-solid fa-prescription text-[11px] text-[#E5C278]"></i>
        <span>Write Rx</span>
    </button>
@endsection

@section('content')
    {{-- Physician Welcome Banner --}}
    @php
        $hour = (int) now()->format('G');
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    @endphp
    <div class="relative overflow-hidden rounded-xl bg-[#0F1D1B] text-stone-200 border border-teal-950 p-6 sm:p-7 mb-6">
        <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 32px 32px;"></div>
        <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
            <div>
                <div class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.14em] text-[#E5C278]">
                    <i class="fa-solid fa-stethoscope text-[10px]"></i>
                    {{ $doctor->doctorProfile?->department }} · {{ $doctor->doctorProfile?->room_number }}
                </div>
                <h2 class="text-xl sm:text-2xl font-semibold text-white tracking-tight mt-1.5">
                    {{ $greeting }}, {{ $doctor->name }}
                </h2>
                <p class="text-xs sm:text-sm text-stone-300/90 mt-1">
                    You have <span class="text-white font-semibold tabular-nums-mono">{{ $stats['today_count'] }}</span> encounters scheduled today and <span class="text-[#E5C278] font-semibold tabular-nums-mono">{{ $stats['pending_triage'] }}</span> pending triage reviews.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <button type="button" data-open-popout="popout-new-record"
                        class="px-3.5 py-2 rounded-lg bg-white/[0.08] hover:bg-white/[0.14] border border-white/10 text-xs font-semibold text-white transition-colors inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-file-medical text-teal-300 text-[11px]"></i>
                    Log Clinical Record
                </button>
                <button type="button" data-open-popout="popout-new-rx"
                        class="px-3.5 py-2 rounded-lg bg-[#E5C278] hover:bg-[#d8b466] text-[#0F1D1B] text-xs font-semibold transition-colors inline-flex items-center gap-2 cursor-pointer">
                    <i class="fa-solid fa-prescription-bottle-medical text-[11px]"></i>
                    Issue Prescription
                </button>
            </div>
        </div>
    </div>

    {{-- KPI Metric Strip --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-500">Today's Queue</span>
                <span class="w-8 h-8 rounded-lg bg-teal-50 text-teal-800 flex items-center justify-center">
                    <i class="fa-regular fa-calendar-check text-sm"></i>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['today_count'] }}</span>
                <span class="text-xs text-stone-400">scheduled</span>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-amber-500/50 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-500">Pending Triage</span>
                <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 flex items-center justify-center">
                    <i class="fa-solid fa-clock-rotate-left text-sm"></i>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold text-amber-800 tabular-nums-mono">{{ $stats['pending_triage'] }}</span>
                <span class="text-xs text-amber-700 font-medium">awaiting review</span>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-500">Registered Patients</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-800 flex items-center justify-center">
                    <i class="fa-solid fa-hospital-user text-sm"></i>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['active_patients'] }}</span>
                <span class="text-xs text-stone-400">active charts</span>
            </div>
        </div>

        <div class="bg-white border border-stone-200/90 rounded-xl p-4 hover:border-teal-700/40 transition-colors">
            <div class="flex items-center justify-between">
                <span class="text-xs font-medium text-stone-500">Active Prescriptions</span>
                <span class="w-8 h-8 rounded-lg bg-sky-50 text-sky-800 flex items-center justify-center">
                    <i class="fa-solid fa-prescription-bottle-medical text-sm"></i>
                </span>
            </div>
            <div class="mt-3 flex items-baseline gap-2">
                <span class="text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $stats['active_rx'] }}</span>
                <span class="text-xs text-stone-400">issued</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Left 2 Columns: Upcoming / Today's Queue --}}
        <div class="xl:col-span-2 space-y-6">
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-zinc-900">Outpatient Queue &amp; Upcoming Visits</h3>
                        <p class="text-xs text-stone-500 mt-0.5">Select any encounter to open the triage &amp; clinical notes slide-over.</p>
                    </div>
                    <a href="{{ route('doctor.appointments') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-800 hover:text-teal-950 shrink-0">
                        View All <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>

                @if($upcomingAppointments->isEmpty())
                    <div class="p-10 text-center text-sm text-stone-500">
                        <i class="fa-regular fa-calendar-xmark text-xl text-stone-300 mb-2 block"></i>
                        No upcoming appointments scheduled.
                    </div>
                @else
                    <div class="divide-y divide-stone-100">
                        @foreach($upcomingAppointments as $apt)
                            @php
                                $aptPayload = [
                                    'code' => $apt->appointment_code,
                                    'time' => $apt->scheduled_at->format('M j, Y · g:i A'),
                                    'patient' => $apt->patient->name,
                                    'mrn' => $apt->patient->patientProfile?->mrn ?? 'N/A',
                                    'reason' => $apt->reason,
                                    'status' => $apt->status,
                                    'room' => $apt->room_number,
                                    'notes' => $apt->doctor_notes,
                                    'update_url' => route('doctor.appointments.update', $apt),
                                ];
                            @endphp
                            <div class="px-5 py-4 hover:bg-[#FAF9F6] transition-colors flex flex-col sm:flex-row sm:items-center justify-between gap-3.5">
                                <div class="flex items-start gap-3.5 min-w-0">
                                    <div class="w-16 shrink-0 px-2 py-1.5 rounded-lg bg-[#F4F3EF] border border-stone-200/90 text-center">
                                        <div class="tabular-nums-mono text-xs font-bold text-zinc-900">{{ $apt->scheduled_at->format('H:i') }}</div>
                                        <div class="tabular-nums-mono text-[10px] font-medium text-teal-800">{{ $apt->scheduled_at->isToday() ? 'Today' : $apt->scheduled_at->format('M j') }}</div>
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <span class="text-sm font-semibold text-zinc-900">{{ $apt->patient->name }}</span>
                                            <span class="tabular-nums-mono text-[11px] text-stone-500">{{ $apt->patient->patientProfile?->mrn }}</span>
                                            <x-status-badge :status="$apt->visit_type" />
                                        </div>
                                        <p class="text-xs text-stone-600 mt-1 line-clamp-1">{{ $apt->reason }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center justify-between sm:justify-end gap-2.5 shrink-0 pl-19 sm:pl-0">
                                    <x-status-badge :status="$apt->status" />
                                    <button type="button"
                                            onclick='openAppointmentTriage(@json($aptPayload))'
                                            class="px-3 py-1.5 rounded-lg border border-stone-300 bg-white hover:border-teal-700 hover:bg-teal-50/50 hover:text-teal-900 text-xs font-semibold text-zinc-700 transition-colors cursor-pointer">
                                        <i class="fa-solid fa-sliders text-[10px] mr-1"></i> Triage
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Recent Clinical Records --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Recent Clinical Records &amp; Vitals</h3>
                    <a href="{{ route('doctor.records') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-teal-800 hover:text-teal-950">
                        All Records <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </a>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($recentRecords as $rec)
                        <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 hover:bg-[#FAF9F6] transition-colors">
                            <div class="min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-sm font-semibold text-zinc-900">{{ $rec->patient->name }}</span>
                                    <x-status-badge :status="$rec->record_type" />
                                    <span class="tabular-nums-mono text-[11px] text-stone-400">{{ $rec->recorded_at->format('M j, Y') }}</span>
                                </div>
                                <div class="text-xs text-stone-700 mt-1 font-medium">{{ $rec->diagnosis }}</div>
                            </div>
                            <div class="flex items-center gap-3 tabular-nums-mono text-[11px] text-stone-600 bg-[#F4F3EF] border border-stone-200/80 px-3 py-1.5 rounded-lg shrink-0 self-start sm:self-center">
                                @if($rec->blood_pressure)
                                    <span>BP <strong class="text-zinc-900">{{ $rec->blood_pressure }}</strong></span>
                                @endif
                                @if($rec->heart_rate)
                                    <span>HR <strong class="text-zinc-900">{{ $rec->heart_rate }}</strong></span>
                                @endif
                                @if($rec->spo2)
                                    <span>SpO2 <strong class="text-zinc-900">{{ $rec->spo2 }}%</strong></span>
                                @endif
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-xs text-stone-500">No clinical records logged yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Column: Refill Requests & Directory Shortcut --}}
        <div class="space-y-6">
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Rx Refill Requests</h3>
                    <span class="tabular-nums-mono text-xs font-semibold px-2 py-0.5 rounded-md bg-amber-50 text-amber-800 border border-amber-200">
                        {{ $refillRequests->count() }}
                    </span>
                </div>
                <div class="divide-y divide-stone-100">
                    @forelse($refillRequests as $rx)
                        <div class="p-4 space-y-2.5">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <div class="text-xs font-semibold text-zinc-900">{{ $rx->medication_name }}</div>
                                    <div class="text-[11px] text-stone-500 mt-0.5">{{ $rx->patient->name }} · {{ $rx->dosage }}</div>
                                </div>
                                <span class="tabular-nums-mono text-[10.5px] font-medium text-teal-800">{{ $rx->rx_number }}</span>
                            </div>
                            <form method="POST" action="{{ route('doctor.prescriptions.status', $rx) }}">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="active">
                                <button type="submit"
                                        class="w-full py-2 px-3 rounded-lg border border-teal-700/30 bg-teal-50 hover:bg-teal-100 text-teal-900 text-xs font-semibold transition-colors cursor-pointer">
                                    <i class="fa-solid fa-check mr-1"></i> Approve Refill Order
                                </button>
                            </form>
                        </div>
                    @empty
                        <div class="p-7 text-center text-xs text-stone-500">
                            <span class="w-9 h-9 rounded-full bg-emerald-50 text-emerald-700 inline-flex items-center justify-center mb-2">
                                <i class="fa-solid fa-check-double text-sm"></i>
                            </span>
                            <div>All pharmacy refill requests are up to date.</div>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Quick Patient Charts Preview --}}
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <h3 class="text-sm font-semibold text-zinc-900">Active Patient Charts</h3>
                    <a href="{{ route('doctor.patients') }}" class="text-xs font-semibold text-teal-800 hover:text-teal-950">Directory</a>
                </div>
                <div class="divide-y divide-stone-100">
                    @foreach($patients->take(4) as $pt)
                        <div class="px-5 py-3 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-2.5 min-w-0">
                                <div class="w-8 h-8 rounded-lg bg-[#F4F3EF] border border-stone-200 flex items-center justify-center text-[11px] font-semibold text-zinc-700 shrink-0">
                                    {{ $pt->initials() }}
                                </div>
                                <div class="min-w-0">
                                    <div class="text-xs font-semibold text-zinc-900 truncate">{{ $pt->name }}</div>
                                    <div class="tabular-nums-mono text-[10.5px] text-stone-500">{{ $pt->patientProfile?->mrn }} · {{ $pt->patientProfile?->blood_group ?? '—' }}</div>
                                </div>
                            </div>
                            <button type="button"
                                    data-open-popout="popout-new-rx"
                                    data-preselect-field="patient_id"
                                    data-preselect-value="{{ $pt->id }}"
                                    class="px-2.5 py-1 rounded-md border border-stone-200 hover:border-teal-700 text-[11px] font-medium text-stone-600 hover:text-teal-800 cursor-pointer shrink-0">
                                + Rx
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection

@push('popouts')
    @include('doctor.partials.popouts')
@endpush
