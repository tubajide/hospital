@extends('layouts.app')

@section('title', 'Patient Directory')
@section('page_title', 'Patient Directory & Charts')
@section('page_subtitle', 'Select any patient to inspect their longitudinal chart in a slide-over panel.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-rx"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-prescription text-[11px]"></i>
        <span>Write Rx</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-stone-600">
            Showing <span class="font-semibold text-zinc-900 tabular-nums-mono">{{ $patients->count() }}</span> registered patient charts
        </div>
        <form method="GET" action="{{ route('doctor.patients') }}" class="flex items-center gap-2">
            <div class="relative flex-1 sm:w-72">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, MRN, or email..."
                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                Search
            </button>
        </form>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Patient &amp; MRN</th>
                        <th class="py-3 px-4">Demographics</th>
                        <th class="py-3 px-4">Allergies &amp; Conditions</th>
                        <th class="py-3 px-4">Latest Vitals</th>
                        <th class="py-3 px-4 text-right">Chart</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($patients as $pt)
                        @php
                            $prof = $pt->patientProfile;
                            $latestRec = $pt->patientRecords->first();
                            $chartPayload = [
                                'id' => $pt->id,
                                'name' => $pt->name,
                                'email' => $pt->email,
                                'phone' => $pt->phone ?? '—',
                                'mrn' => $prof?->mrn ?? 'N/A',
                                'dob' => $prof?->date_of_birth?->format('M j, Y') ?? '—',
                                'age' => $prof?->age() ? $prof->age() . ' yrs' : '—',
                                'gender' => $prof?->gender ?? '—',
                                'blood_group' => $prof?->blood_group ?? '—',
                                'allergies' => $prof?->allergies ?? 'None recorded',
                                'conditions' => $prof?->chronic_conditions ?? 'None recorded',
                                'insurance' => $prof?->insurance_provider ?? 'Self-pay / Unlisted',
                                'emergency' => trim(($prof?->emergency_contact_name ?? '') . ' ' . ($prof?->emergency_contact_phone ?? '')) ?: 'Not listed',
                                'records' => $pt->patientRecords->map(fn ($r) => [
                                    'date' => $r->recorded_at->format('M j, Y'),
                                    'type' => ucfirst(str_replace('_', ' ', $r->record_type)),
                                    'diagnosis' => $r->diagnosis,
                                    'bp' => $r->blood_pressure,
                                    'hr' => $r->heart_rate,
                                    'spo2' => $r->spo2,
                                ])->values(),
                                'prescriptions' => $pt->patientPrescriptions->map(fn ($rx) => [
                                    'rx' => $rx->rx_number,
                                    'med' => $rx->medication_name,
                                    'dosage' => $rx->dosage,
                                    'freq' => $rx->frequency,
                                    'status' => ucfirst(str_replace('_', ' ', $rx->status)),
                                ])->values(),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6] transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-md bg-stone-100 border border-stone-200 flex items-center justify-center text-xs font-semibold text-zinc-700 shrink-0">
                                        {{ $pt->initials() }}
                                    </div>
                                    <div>
                                        <div class="font-semibold text-zinc-900">{{ $pt->name }}</div>
                                        <div class="tabular-nums-mono text-[11px] text-teal-800">{{ $prof?->mrn }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-stone-600">
                                <div>{{ $prof?->gender ?? '—' }} · {{ $prof?->age() ? $prof->age() . ' yrs' : '—' }}</div>
                                <div class="mt-0.5 tabular-nums-mono text-[11px]">Blood: <strong class="text-zinc-900">{{ $prof?->blood_group ?? '—' }}</strong></div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                @if($prof?->allergies && ! str_contains(strtolower($prof->allergies), 'none'))
                                    <div class="inline-flex items-center gap-1 text-[11px] font-medium text-rose-800 bg-rose-50 border border-rose-200 px-2 py-0.5 rounded mb-1">
                                        <i class="fa-solid fa-triangle-exclamation text-[10px]"></i>
                                        {{ \Illuminate\Support\Str::limit($prof->allergies, 38) }}
                                    </div>
                                @endif
                                <div class="text-xs text-stone-600 line-clamp-1">{{ $prof?->chronic_conditions ?? 'No chronic conditions listed' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                @if($latestRec)
                                    <div class="tabular-nums-mono text-xs text-zinc-800">
                                        BP {{ $latestRec->blood_pressure ?? '—' }} · HR {{ $latestRec->heart_rate ?? '—' }}
                                    </div>
                                    <div class="tabular-nums-mono text-[11px] text-stone-400">{{ $latestRec->recorded_at->format('M j, Y') }}</div>
                                @else
                                    <span class="text-xs text-stone-400">No vitals yet</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openPatientChart(@json($chartPayload))'
                                        class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 transition-colors cursor-pointer">
                                    <i class="fa-regular fa-folder-open text-[11px] mr-1"></i> Open Chart
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-stone-500">No patients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    {{-- Full Patient Chart Slide-Over --}}
    <x-slide-popout id="popout-patient-chart"
                    title="Patient Clinical Chart"
                    subtitle="Demographics, allergy alerts, recent encounters, and active medications."
                    badge="EHR Chart"
                    size="max-w-xl">
        <div class="space-y-5">
            {{-- Header Card --}}
            <div class="p-4 rounded-md bg-[#FAF9F6] border border-stone-200 flex items-start justify-between gap-4">
                <div>
                    <div id="chart-mrn" class="tabular-nums-mono text-xs font-semibold text-teal-800"></div>
                    <h3 id="chart-name" class="text-lg font-semibold text-zinc-900 mt-0.5"></h3>
                    <div id="chart-meta" class="text-xs text-stone-600 mt-1"></div>
                </div>
                <div class="text-right shrink-0">
                    <div class="text-[10px] uppercase tracking-wider text-stone-400">Blood Group</div>
                    <div id="chart-blood" class="tabular-nums-mono text-base font-bold text-zinc-900 mt-0.5"></div>
                </div>
            </div>

            {{-- Allergy Alert --}}
            <div class="p-3.5 rounded-md bg-rose-50/70 border border-rose-200/80">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-rose-800 flex items-center gap-1.5">
                    <i class="fa-solid fa-triangle-exclamation"></i>
                    Allergies &amp; Adverse Reactions
                </div>
                <div id="chart-allergies" class="text-xs text-rose-950 mt-1 font-medium"></div>
            </div>

            {{-- Details Grid --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Chronic Conditions</div>
                    <div id="chart-conditions" class="text-zinc-800 font-medium mt-1"></div>
                </div>
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Insurance &amp; Contact</div>
                    <div id="chart-insurance" class="text-zinc-800 font-medium mt-1"></div>
                    <div id="chart-phone" class="tabular-nums-mono text-stone-500 mt-0.5"></div>
                </div>
            </div>

            {{-- Recent Encounters --}}
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Recent Clinical Records</div>
                <div id="chart-records" class="space-y-2"></div>
            </div>

            {{-- Active Prescriptions --}}
            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Prescriptions</div>
                <div id="chart-rx" class="space-y-2"></div>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" id="chart-btn-record"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-zinc-800 cursor-pointer">
                <i class="fa-solid fa-heart-pulse text-teal-700 mr-1"></i> Log Vitals
            </button>
            <button type="button" id="chart-btn-rx"
                    class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
                <i class="fa-solid fa-prescription mr-1"></i> Write Rx
            </button>
        </x-slot:footer>
    </x-slide-popout>

    @include('doctor.partials.popouts')
@endpush

@push('scripts')
<script>
    window.openPatientChart = function (pt) {
        document.getElementById('chart-mrn').textContent = pt.mrn;
        document.getElementById('chart-name').textContent = pt.name;
        document.getElementById('chart-meta').textContent = `${pt.gender} · ${pt.age} (DOB: ${pt.dob})`;
        document.getElementById('chart-blood').textContent = pt.blood_group;
        document.getElementById('chart-allergies').textContent = pt.allergies;
        document.getElementById('chart-conditions').textContent = pt.conditions;
        document.getElementById('chart-insurance').textContent = pt.insurance;
        document.getElementById('chart-phone').textContent = pt.phone;

        const recContainer = document.getElementById('chart-records');
        recContainer.innerHTML = pt.records.length
            ? pt.records.map(r => `
                <div class="p-3 rounded-md border border-stone-200 bg-white">
                    <div class="flex items-center justify-between text-[11px] text-stone-500">
                        <span class="font-semibold text-teal-800">${r.type}</span>
                        <span class="tabular-nums-mono">${r.date}</span>
                    </div>
                    <div class="text-xs font-semibold text-zinc-900 mt-1">${r.diagnosis}</div>
                    <div class="tabular-nums-mono text-[11px] text-stone-500 mt-1">
                        BP: ${r.bp || '—'} · HR: ${r.hr || '—'} bpm · SpO2: ${r.spo2 ? r.spo2 + '%' : '—'}
                    </div>
                </div>
            `).join('')
            : '<div class="text-xs text-stone-400 italic">No clinical records logged yet.</div>';

        const rxContainer = document.getElementById('chart-rx');
        rxContainer.innerHTML = pt.prescriptions.length
            ? pt.prescriptions.map(rx => `
                <div class="p-3 rounded-md border border-stone-200 bg-white flex items-center justify-between gap-2">
                    <div>
                        <div class="text-xs font-semibold text-zinc-900">${rx.med} <span class="font-normal text-stone-500">(${rx.dosage})</span></div>
                        <div class="text-[11px] text-stone-500 mt-0.5">${rx.freq}</div>
                    </div>
                    <span class="tabular-nums-mono text-[11px] px-2 py-0.5 rounded bg-stone-100 text-stone-700">${rx.status}</span>
                </div>
            `).join('')
            : '<div class="text-xs text-stone-400 italic">No prescriptions on file.</div>';

        const rxBtn = document.getElementById('chart-btn-rx');
        rxBtn.onclick = function () {
            const select = document.querySelector('#popout-new-rx select[name="patient_id"]');
            if (select) select.value = pt.id;
            window.openPopout('popout-new-rx');
        };

        const recBtn = document.getElementById('chart-btn-record');
        recBtn.onclick = function () {
            const select = document.querySelector('#popout-new-record select[name="patient_id"]');
            if (select) select.value = pt.id;
            window.openPopout('popout-new-record');
        };

        window.openPopout('popout-patient-chart');
    };
</script>
@endpush
