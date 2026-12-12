@extends('layouts.app')

@section('title', 'My Appointments')
@section('page_title', 'My Appointments')
@section('page_subtitle', 'Track upcoming clinic visits, view physician notes, or request a new consultation.')

@section('header_actions')
    <button type="button" data-open-popout="popout-book-appointment"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-regular fa-calendar-plus text-[11px]"></i>
        <span>Book Appointment</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Code &amp; Date</th>
                        <th class="py-3 px-4">Physician</th>
                        <th class="py-3 px-4">Reason &amp; Location</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Details</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($appointments as $apt)
                        @php
                            $detailPayload = [
                                'code' => $apt->appointment_code,
                                'date' => $apt->scheduled_at->format('l, M j, Y · g:i A'),
                                'doctor' => $apt->doctor->name,
                                'specialty' => $apt->doctor->doctorProfile?->specialty ?? 'General Medicine',
                                'department' => $apt->doctor->doctorProfile?->department ?? 'Outpatient',
                                'room' => $apt->room_number ?? 'Main Clinic',
                                'visit_type' => ucfirst(str_replace('_', ' ', $apt->visit_type)),
                                'status' => ucfirst(str_replace('_', ' ', $apt->status)),
                                'reason' => $apt->reason,
                                'notes' => $apt->doctor_notes ?? 'No physician notes recorded yet.',
                                'can_cancel' => in_array($apt->status, ['pending', 'confirmed'], true),
                                'cancel_url' => route('patient.appointments.cancel', $apt),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6] transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono text-xs font-semibold text-teal-800">{{ $apt->appointment_code }}</div>
                                <div class="tabular-nums-mono text-xs text-stone-600 mt-0.5">{{ $apt->scheduled_at->format('M j, Y · g:i A') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $apt->doctor->name }}</div>
                                <div class="text-xs text-stone-500">{{ $apt->doctor->doctorProfile?->specialty }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <div class="text-xs text-zinc-800 line-clamp-1">{{ $apt->reason }}</div>
                                <div class="text-[11px] text-stone-500 mt-0.5 flex items-center gap-2">
                                    <x-status-badge :status="$apt->visit_type" />
                                    <span>{{ $apt->room_number ?? 'TBD' }}</span>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$apt->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('print.appointment', $apt) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 text-xs font-medium text-zinc-700">
                                    <i class="fa-solid fa-print text-[10px]"></i> Slip
                                </a>
                                <button type="button"
                                        onclick='openPatientAppointmentDetail(@json($detailPayload))'
                                        class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 transition-colors cursor-pointer">
                                    View Slide-Over
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-stone-500">
                                You have not booked any appointments yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    {{-- Appointment Detail Slide-Over --}}
    <x-slide-popout id="popout-patient-apt-detail"
                    title="Appointment Details"
                    subtitle="Complete visit summary, suite location, and physician notes."
                    badge="Visit Summary">
        <div class="space-y-4 text-sm">
            <div class="p-4 rounded-md bg-[#FAF9F6] border border-stone-200 space-y-1.5">
                <div class="flex items-center justify-between">
                    <span id="p-apt-code" class="tabular-nums-mono text-xs font-semibold text-teal-800"></span>
                    <span id="p-apt-status" class="text-xs font-semibold text-zinc-700"></span>
                </div>
                <div id="p-apt-doctor" class="text-base font-semibold text-zinc-900"></div>
                <div id="p-apt-specialty" class="text-xs text-stone-500"></div>
                <div id="p-apt-date" class="tabular-nums-mono text-xs text-zinc-800 pt-1"></div>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Visit Format</div>
                    <div id="p-apt-type" class="font-semibold text-zinc-900 mt-0.5"></div>
                </div>
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Location / Room</div>
                    <div id="p-apt-room" class="font-semibold text-zinc-900 mt-0.5"></div>
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Reason for Visit</div>
                <p id="p-apt-reason" class="text-xs text-zinc-700 leading-relaxed p-3 rounded-md border border-stone-200 bg-white"></p>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Physician Notes</div>
                <p id="p-apt-notes" class="text-xs text-zinc-700 leading-relaxed p-3 rounded-md border border-stone-200 bg-[#FAF9F6]"></p>
            </div>
        </div>

        <x-slot:footer>
            <form id="form-cancel-apt" method="POST" action="" class="hidden">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="px-3.5 py-2 rounded-md border border-rose-300 bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-semibold cursor-pointer">
                    Cancel Appointment
                </button>
            </form>
            <button type="button" data-close-popout="popout-patient-apt-detail"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Close
            </button>
        </x-slot:footer>
    </x-slide-popout>

    @include('patient.partials.book-popout')
@endpush

@push('scripts')
<script>
    window.openPatientAppointmentDetail = function (apt) {
        document.getElementById('p-apt-code').textContent = apt.code;
        document.getElementById('p-apt-status').textContent = apt.status;
        document.getElementById('p-apt-doctor').textContent = apt.doctor;
        document.getElementById('p-apt-specialty').textContent = `${apt.specialty} · ${apt.department}`;
        document.getElementById('p-apt-date').textContent = apt.date;
        document.getElementById('p-apt-type').textContent = apt.visit_type;
        document.getElementById('p-apt-room').textContent = apt.room;
        document.getElementById('p-apt-reason').textContent = apt.reason;
        document.getElementById('p-apt-notes').textContent = apt.notes;

        const cancelForm = document.getElementById('form-cancel-apt');
        if (apt.can_cancel) {
            cancelForm.action = apt.cancel_url;
            cancelForm.classList.remove('hidden');
        } else {
            cancelForm.classList.add('hidden');
        }

        window.openPopout('popout-patient-apt-detail');
    };
</script>
@endpush
