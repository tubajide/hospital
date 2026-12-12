@extends('layouts.app')

@section('title', 'Medical Records')
@section('page_title', 'Medical Records & Lab Results')
@section('page_subtitle', 'Your verified clinical encounters, diagnostic impressions, and recorded vitals.')

@section('content')
    <div class="space-y-3.5">
        @forelse($records as $rec)
            @php
                $recPayload = [
                    'type' => ucfirst(str_replace('_', ' ', $rec->record_type)),
                    'date' => $rec->recorded_at->format('M j, Y · g:i A'),
                    'doctor' => $rec->doctor->name,
                    'specialty' => $rec->doctor->doctorProfile?->specialty ?? '',
                    'diagnosis' => $rec->diagnosis,
                    'symptoms' => $rec->symptoms ?? 'None recorded.',
                    'plan' => $rec->treatment_plan ?? 'No follow-up notes recorded.',
                    'bp' => $rec->blood_pressure ?? '—',
                    'hr' => $rec->heart_rate ? $rec->heart_rate . ' bpm' : '—',
                    'temp' => $rec->temperature ? $rec->temperature . ' °C' : '—',
                    'spo2' => $rec->spo2 ? $rec->spo2 . '%' : '—',
                    'weight' => $rec->weight_kg ? $rec->weight_kg . ' kg' : '—',
                ];
            @endphp
            <div class="bg-white border border-stone-200/90 rounded-lg p-5 hover:border-stone-300 transition-colors">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <x-status-badge :status="$rec->record_type" />
                            <span class="tabular-nums-mono text-xs text-stone-500">{{ $rec->recorded_at->format('M j, Y') }}</span>
                            <span class="text-xs text-stone-400">·</span>
                            <span class="text-xs text-stone-600">{{ $rec->doctor->name }}</span>
                        </div>
                        <h3 class="text-base font-semibold text-zinc-900 mt-1.5">{{ $rec->diagnosis }}</h3>
                        <p class="text-xs text-stone-600 mt-1 line-clamp-2">{{ $rec->treatment_plan }}</p>
                    </div>
                    <button type="button"
                            onclick='openRecordDetail(@json($recPayload))'
                            class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 shrink-0 self-start cursor-pointer">
                        Open Full Report
                    </button>
                </div>

                <div class="mt-4 pt-3 border-t border-stone-100 flex flex-wrap items-center gap-4 tabular-nums-mono text-[11px] text-stone-600">
                    <span>BP: <strong class="text-zinc-900">{{ $rec->blood_pressure ?? '—' }}</strong></span>
                    <span>HR: <strong class="text-zinc-900">{{ $rec->heart_rate ?? '—' }}</strong> bpm</span>
                    <span>Temp: <strong class="text-zinc-900">{{ $rec->temperature ?? '—' }}</strong> °C</span>
                    <span>SpO2: <strong class="text-zinc-900">{{ $rec->spo2 ? $rec->spo2 . '%' : '—' }}</strong></span>
                </div>
            </div>
        @empty
            <div class="bg-white border border-stone-200/90 rounded-lg p-10 text-center text-sm text-stone-500">
                No medical records have been uploaded to your chart yet.
            </div>
        @endforelse
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-record-detail"
                    title="Clinical Report"
                    subtitle="Verified medical record from Maryam Abacha Women & Children Hospital, Sokoto."
                    badge="Medical Record"
                    size="max-w-xl">
        <div class="space-y-4">
            <div class="p-4 rounded-md bg-[#FAF9F6] border border-stone-200">
                <div class="flex items-center justify-between text-xs">
                    <span id="rec-d-type" class="font-semibold text-teal-800"></span>
                    <span id="rec-d-date" class="tabular-nums-mono text-stone-500"></span>
                </div>
                <h3 id="rec-d-diag" class="text-base font-semibold text-zinc-900 mt-1.5"></h3>
                <div id="rec-d-doc" class="text-xs text-stone-500 mt-1"></div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-2">Recorded Vital Signs</div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5 text-xs">
                    <div class="p-2.5 rounded border border-stone-200">
                        <div class="text-stone-400">Blood Pressure</div>
                        <div id="rec-d-bp" class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5"></div>
                    </div>
                    <div class="p-2.5 rounded border border-stone-200">
                        <div class="text-stone-400">Heart Rate</div>
                        <div id="rec-d-hr" class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5"></div>
                    </div>
                    <div class="p-2.5 rounded border border-stone-200">
                        <div class="text-stone-400">Temperature</div>
                        <div id="rec-d-temp" class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5"></div>
                    </div>
                    <div class="p-2.5 rounded border border-stone-200">
                        <div class="text-stone-400">SpO2</div>
                        <div id="rec-d-spo2" class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5"></div>
                    </div>
                    <div class="p-2.5 rounded border border-stone-200">
                        <div class="text-stone-400">Weight</div>
                        <div id="rec-d-weight" class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5"></div>
                    </div>
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Presenting Symptoms</div>
                <p id="rec-d-sym" class="text-xs text-zinc-700 leading-relaxed p-3 rounded-md border border-stone-200"></p>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Treatment Plan &amp; Findings</div>
                <p id="rec-d-plan" class="text-xs text-zinc-700 leading-relaxed p-3 rounded-md border border-stone-200 bg-[#FAF9F6]"></p>
            </div>
        </div>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-record-detail"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Close Report
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openRecordDetail = function (rec) {
        document.getElementById('rec-d-type').textContent = rec.type;
        document.getElementById('rec-d-date').textContent = rec.date;
        document.getElementById('rec-d-diag').textContent = rec.diagnosis;
        document.getElementById('rec-d-doc').textContent = rec.doctor + (rec.specialty ? ' · ' + rec.specialty : '');
        document.getElementById('rec-d-bp').textContent = rec.bp;
        document.getElementById('rec-d-hr').textContent = rec.hr;
        document.getElementById('rec-d-temp').textContent = rec.temp;
        document.getElementById('rec-d-spo2').textContent = rec.spo2;
        document.getElementById('rec-d-weight').textContent = rec.weight;
        document.getElementById('rec-d-sym').textContent = rec.symptoms;
        document.getElementById('rec-d-plan').textContent = rec.plan;
        window.openPopout('popout-record-detail');
    };
</script>
@endpush
