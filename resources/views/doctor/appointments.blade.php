@extends('layouts.app')

@section('title', 'Appointments & Queue')
@section('page_title', 'Appointments & Triage Queue')
@section('page_subtitle', 'Review, confirm, and document patient consultations.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-record"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px]"></i>
        <span>Log Encounter</span>
    </button>
@endsection

@section('content')
    {{-- Filter & Search Bar --}}
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Consultation', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('doctor.appointments', ['status' => $key, 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $status === $key ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('doctor.appointments') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search patient or APT code..."
                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    {{-- Appointments Table (Responsive) --}}
    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Code &amp; Schedule</th>
                        <th class="py-3 px-4">Patient</th>
                        <th class="py-3 px-4">Reason for Visit</th>
                        <th class="py-3 px-4">Type / Room</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($appointments as $apt)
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
                        <tr class="hover:bg-[#FAF9F6] transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono text-xs font-semibold text-teal-800">{{ $apt->appointment_code }}</div>
                                <div class="tabular-nums-mono text-xs text-stone-600 mt-0.5">{{ $apt->scheduled_at->format('M j, Y · H:i') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900 text-sm">{{ $apt->patient->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">
                                    {{ $apt->patient->patientProfile?->mrn }} · {{ $apt->patient->patientProfile?->blood_group ?? '—' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <div class="text-xs text-zinc-800 line-clamp-2">{{ $apt->reason }}</div>
                                @if($apt->doctor_notes)
                                    <div class="text-[11px] text-stone-500 mt-1 line-clamp-1">
                                        <i class="fa-regular fa-note-sticky mr-1"></i>{{ $apt->doctor_notes }}
                                    </div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$apt->visit_type" />
                                <div class="text-[11px] text-stone-500 mt-1">{{ $apt->room_number ?? 'TBD' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$apt->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openAppointmentTriage(@json($aptPayload))'
                                        class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 transition-colors cursor-pointer">
                                    <i class="fa-solid fa-sliders text-[10px] mr-1"></i> Manage
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-stone-500">
                                No appointments matched your filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    @include('doctor.partials.popouts')
@endpush
