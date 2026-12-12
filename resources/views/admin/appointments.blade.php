@extends('layouts.app')

@section('title', 'All Appointments')
@section('page_title', 'Hospital Appointments Monitor')
@section('page_subtitle', 'Oversee clinic schedules, reassign physicians, and update appointment status.')

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach(['all' => 'All', 'pending' => 'Pending', 'confirmed' => 'Confirmed', 'in_progress' => 'In Consultation', 'completed' => 'Completed', 'cancelled' => 'Cancelled'] as $key => $label)
                <a href="{{ route('admin.appointments', ['status' => $key, 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium {{ $status === $key ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.appointments') }}" class="flex items-center gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search code, patient, or doctor..."
                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Code &amp; Date</th>
                        <th class="py-3 px-4">Patient</th>
                        <th class="py-3 px-4">Assigned Physician</th>
                        <th class="py-3 px-4">Type / Room</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Manage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($appointments as $apt)
                        @php
                            $payload = [
                                'code' => $apt->appointment_code,
                                'patient' => $apt->patient->name,
                                'doctor_id' => $apt->doctor_id,
                                'status' => $apt->status,
                                'room' => $apt->room_number ?? '',
                                'notes' => $apt->doctor_notes ?? '',
                                'update_url' => route('admin.appointments.update', $apt),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono text-xs font-semibold text-teal-800">{{ $apt->appointment_code }}</div>
                                <div class="tabular-nums-mono text-xs text-stone-500">{{ $apt->scheduled_at->format('M j, Y · H:i') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $apt->patient->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $apt->patient->patientProfile?->mrn }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-medium text-zinc-900">{{ $apt->doctor->name }}</div>
                                <div class="text-xs text-stone-500">{{ $apt->doctor->doctorProfile?->department }}</div>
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
                                        onclick='openAdminAptManage(@json($payload))'
                                        class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 cursor-pointer">
                                    <i class="fa-solid fa-sliders text-[10px] mr-1"></i> Reassign
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-stone-500">No appointments found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-admin-apt"
                    title="Manage Appointment"
                    subtitle="Reassign physician, update clinic room, or change visit status."
                    badge="Dispatch">
        <div class="mb-4 p-3.5 rounded-md bg-[#FAF9F6] border border-stone-200 text-xs">
            <div id="ad-apt-code" class="tabular-nums-mono font-semibold text-teal-800"></div>
            <div id="ad-apt-patient" class="text-sm font-semibold text-zinc-900 mt-0.5"></div>
        </div>

        <form id="form-admin-apt" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Assigned Physician</label>
                <select id="ad-apt-doctor" name="doctor_id" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }} ({{ $doc->doctorProfile?->department }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Status</label>
                <select id="ad-apt-status" name="status" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="in_progress">In Consultation</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Suite / Clinic Room</label>
                <input type="text" id="ad-apt-room" name="room_number"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Admin / Clinical Notes</label>
                <textarea id="ad-apt-notes" name="doctor_notes" rows="3"
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700"></textarea>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-admin-apt"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-admin-apt"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Save Update
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openAdminAptManage = function (apt) {
        document.getElementById('form-admin-apt').action = apt.update_url;
        document.getElementById('ad-apt-code').textContent = apt.code;
        document.getElementById('ad-apt-patient').textContent = apt.patient;
        document.getElementById('ad-apt-doctor').value = apt.doctor_id;
        document.getElementById('ad-apt-status').value = apt.status;
        document.getElementById('ad-apt-room').value = apt.room;
        document.getElementById('ad-apt-notes').value = apt.notes;
        window.openPopout('popout-admin-apt');
    };
</script>
@endpush
