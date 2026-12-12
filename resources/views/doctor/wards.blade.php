@extends('layouts.app')

@section('title', 'Ward Admissions')
@section('page_title', 'Ward Admissions & Inpatient Beds')
@section('page_subtitle', 'Admit patients to Maternity, Postnatal, Pediatric, or SCBU beds and manage discharges.')

@section('content')
    <div class="space-y-6">
        @foreach($wards as $ward)
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex items-center justify-between">
                    <div>
                        <h2 class="text-sm font-semibold text-zinc-900">{{ $ward->name }}</h2>
                        <div class="text-xs text-stone-500 mt-0.5">{{ $ward->wing }} · {{ $ward->nurse_in_charge }}</div>
                    </div>
                    <span class="tabular-nums-mono text-xs text-stone-600">
                        {{ $ward->beds->where('status', 'available')->count() }} available
                    </span>
                </div>

                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach($ward->beds as $bed)
                        @php
                            $payload = [
                                'code' => $bed->bed_code,
                                'ward' => $ward->name,
                                'status' => $bed->status,
                                'patient_id' => $bed->patient_id ?? '',
                                'notes' => $bed->admission_notes ?? '',
                                'url' => route('doctor.wards.admit', $bed),
                            ];
                        @endphp
                        <div class="rounded-lg border p-4 flex flex-col justify-between gap-3 {{ $bed->status === 'occupied' ? 'border-rose-200 bg-rose-50/35' : 'border-stone-200 bg-[#FAF9F6]' }}">
                            <div>
                                <div class="flex items-center justify-between">
                                    <span class="tabular-nums-mono text-xs font-bold text-zinc-900">{{ $bed->bed_code }}</span>
                                    <x-status-badge :status="$bed->status" />
                                </div>
                                @if($bed->patient)
                                    <div class="mt-2.5 text-xs font-semibold text-zinc-900">{{ $bed->patient->name }}</div>
                                    <div class="tabular-nums-mono text-[11px] text-teal-800">{{ $bed->patient->patientProfile?->mrn }}</div>
                                    <p class="text-[11px] text-stone-500 mt-1 line-clamp-2">{{ $bed->admission_notes }}</p>
                                @else
                                    <div class="mt-2.5 text-xs text-stone-500">{{ $bed->status === 'cleaning' ? 'Sanitizing' : 'Available for admission' }}</div>
                                @endif
                            </div>
                            <button type="button" onclick='openDocBed(@json($payload))'
                                    class="w-full py-1.5 px-3 rounded-md border border-stone-300 bg-white hover:border-teal-700 text-xs font-semibold text-zinc-700 cursor-pointer">
                                {{ $bed->status === 'occupied' ? 'Discharge / Update' : 'Admit Patient' }}
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-doc-bed" title="Ward Admission &amp; Discharge" subtitle="Assign an inpatient bed or discharge to cleaning." badge="Inpatient">
        <div class="mb-4 p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 text-xs">
            <div id="db-code" class="tabular-nums-mono font-bold text-teal-800"></div>
            <div id="db-ward" class="text-zinc-800 font-medium mt-0.5"></div>
        </div>
        <form id="form-doc-bed" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Action / Status</label>
                <select id="db-status" name="status" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="occupied">Admit / Keep Occupied</option>
                    <option value="cleaning">Discharge (Send to Cleaning)</option>
                    <option value="available">Mark Available</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Patient</label>
                <select id="db-patient" name="patient_id" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="">Select patient...</option>
                    @foreach($patients as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Admission / Referral Notes</label>
                <textarea id="db-notes" name="admission_notes" rows="3" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md"></textarea>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-doc-bed" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-doc-bed" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Confirm</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openDocBed = function (b) {
        document.getElementById('form-doc-bed').action = b.url;
        document.getElementById('db-code').textContent = b.code;
        document.getElementById('db-ward').textContent = b.ward;
        document.getElementById('db-status').value = b.status === 'available' ? 'occupied' : b.status;
        document.getElementById('db-patient').value = b.patient_id;
        document.getElementById('db-notes').value = b.notes;
        window.openPopout('popout-doc-bed');
    };
</script>
@endpush
