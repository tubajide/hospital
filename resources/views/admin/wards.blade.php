@extends('layouts.app')

@section('title', 'Wards & Bed Occupancy')
@section('page_title', 'Wards & Bed Occupancy')
@section('page_subtitle', 'Monitor Maternity, Postnatal, Pediatric, and SCBU bed capacity in real time.')

@section('content')
    {{-- Capacity Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Total Hospital Beds</div>
            <div class="mt-2 text-2xl font-semibold text-zinc-900 tabular-nums-mono">{{ $summary['total'] }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Occupied</div>
            <div class="mt-2 text-2xl font-semibold text-rose-700 tabular-nums-mono">{{ $summary['occupied'] }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Available</div>
            <div class="mt-2 text-2xl font-semibold text-emerald-700 tabular-nums-mono">{{ $summary['available'] }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Sanitizing / Cleaning</div>
            <div class="mt-2 text-2xl font-semibold text-amber-700 tabular-nums-mono">{{ $summary['cleaning'] }}</div>
        </div>
    </div>

    {{-- Wards Grid --}}
    <div class="space-y-6">
        @foreach($wards as $ward)
            <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
                <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <h2 class="text-sm font-semibold text-zinc-900">{{ $ward->name }}</h2>
                        <div class="text-xs text-stone-500 mt-0.5">{{ $ward->wing }} · In-charge: {{ $ward->nurse_in_charge }}</div>
                    </div>
                    <div class="tabular-nums-mono text-xs text-stone-600">
                        {{ $ward->beds->where('status', 'occupied')->count() }} / {{ $ward->beds->count() }} occupied
                    </div>
                </div>

                <div class="p-5 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
                    @foreach($ward->beds as $bed)
                        @php
                            $bedPayload = [
                                'bed_code' => $bed->bed_code,
                                'ward' => $ward->name,
                                'status' => $bed->status,
                                'patient_id' => $bed->patient_id ?? '',
                                'doctor_id' => $bed->doctor_id ?? '',
                                'notes' => $bed->admission_notes ?? '',
                                'update_url' => route('admin.wards.bed.update', $bed),
                            ];
                            $borderTone = match($bed->status) {
                                'occupied' => 'border-rose-200 bg-rose-50/35',
                                'cleaning' => 'border-amber-200 bg-amber-50/35',
                                default => 'border-stone-200 bg-[#FAF9F6]',
                            };
                        @endphp
                        <div class="rounded-lg border p-4 flex flex-col justify-between gap-3 {{ $borderTone }}">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="tabular-nums-mono text-xs font-bold text-zinc-900">{{ $bed->bed_code }}</span>
                                    <x-status-badge :status="$bed->status" />
                                </div>
                                @if($bed->status === 'occupied' && $bed->patient)
                                    <div class="mt-2.5 text-xs font-semibold text-zinc-900">{{ $bed->patient->name }}</div>
                                    <div class="tabular-nums-mono text-[11px] text-teal-800">{{ $bed->patient->patientProfile?->mrn }}</div>
                                    @if($bed->doctor)
                                        <div class="text-[11px] text-stone-500 mt-0.5">{{ $bed->doctor->name }}</div>
                                    @endif
                                @else
                                    <div class="mt-2.5 text-xs text-stone-500">
                                        {{ $bed->status === 'cleaning' ? 'Sanitization in progress' : 'Ready for admission' }}
                                    </div>
                                @endif
                            </div>

                            <button type="button"
                                    onclick='openBedManager(@json($bedPayload))'
                                    class="w-full py-1.5 px-3 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-semibold text-zinc-700 cursor-pointer">
                                Manage Bed
                            </button>
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-manage-bed"
                    title="Manage Ward Bed"
                    subtitle="Admit a patient, discharge, or mark bed for cleaning."
                    badge="Ward Control">
        <div class="mb-4 p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 text-xs">
            <div id="bed-m-code" class="tabular-nums-mono font-bold text-teal-800"></div>
            <div id="bed-m-ward" class="text-zinc-800 font-medium mt-0.5"></div>
        </div>

        <form id="form-manage-bed" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Bed Status</label>
                <select id="bed-m-status" name="status" required
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    <option value="available">Available (Discharged / Ready)</option>
                    <option value="occupied">Occupied (Admit Patient)</option>
                    <option value="cleaning">Cleaning / Sanitization</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Patient (Required if Occupied)</label>
                <select id="bed-m-patient" name="patient_id"
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    <option value="">No patient assigned</option>
                    @foreach($patients as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Attending Physician</label>
                <select id="bed-m-doctor" name="doctor_id"
                        class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    <option value="">Unassigned</option>
                    @foreach($doctors as $doc)
                        <option value="{{ $doc->id }}">{{ $doc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Admission / Nursing Notes</label>
                <textarea id="bed-m-notes" name="admission_notes" rows="3"
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700"></textarea>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-manage-bed"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-manage-bed"
                    class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">
                Update Bed
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openBedManager = function (bed) {
        document.getElementById('form-manage-bed').action = bed.update_url;
        document.getElementById('bed-m-code').textContent = bed.bed_code;
        document.getElementById('bed-m-ward').textContent = bed.ward;
        document.getElementById('bed-m-status').value = bed.status;
        document.getElementById('bed-m-patient').value = bed.patient_id;
        document.getElementById('bed-m-doctor').value = bed.doctor_id;
        document.getElementById('bed-m-notes').value = bed.notes;
        window.openPopout('popout-manage-bed');
    };
</script>
@endpush
