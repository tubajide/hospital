@extends('layouts.app')

@section('title', 'Clinical Records')
@section('page_title', 'Clinical Records & Vitals')
@section('page_subtitle', 'Documented consultations, diagnostic impressions, and vital sign logs.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-record"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px]"></i>
        <span>Log Clinical Record</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        @foreach(['all' => 'All Records', 'consultation' => 'Consultations', 'lab_result' => 'Lab Results', 'imaging' => 'Imaging', 'discharge' => 'Discharge'] as $key => $label)
            <a href="{{ route('doctor.records', ['type' => $key]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $type === $key ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-3.5">
        @forelse($records as $rec)
            <div class="bg-white border border-stone-200/90 rounded-lg p-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3 pb-3.5 border-b border-stone-100">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-zinc-900">{{ $rec->patient->name }}</span>
                            <span class="tabular-nums-mono text-[11px] text-teal-800">{{ $rec->patient->patientProfile?->mrn }}</span>
                            <x-status-badge :status="$rec->record_type" />
                        </div>
                        <h3 class="text-[15px] font-semibold text-zinc-900 mt-1.5">{{ $rec->diagnosis }}</h3>
                    </div>
                    <div class="tabular-nums-mono text-xs text-stone-500 shrink-0">
                        {{ $rec->recorded_at->format('M j, Y · H:i') }}
                    </div>
                </div>

                {{-- Vitals Strip --}}
                <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 my-3.5">
                    <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                        <div class="text-[10px] uppercase tracking-wider text-stone-400">Blood Pressure</div>
                        <div class="tabular-nums-mono text-xs font-semibold text-zinc-900 mt-0.5">{{ $rec->blood_pressure ?? '—' }} <span class="font-normal text-stone-400">mmHg</span></div>
                    </div>
                    <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                        <div class="text-[10px] uppercase tracking-wider text-stone-400">Heart Rate</div>
                        <div class="tabular-nums-mono text-xs font-semibold text-zinc-900 mt-0.5">{{ $rec->heart_rate ?? '—' }} <span class="font-normal text-stone-400">bpm</span></div>
                    </div>
                    <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                        <div class="text-[10px] uppercase tracking-wider text-stone-400">Temperature</div>
                        <div class="tabular-nums-mono text-xs font-semibold text-zinc-900 mt-0.5">{{ $rec->temperature ? $rec->temperature . ' °C' : '—' }}</div>
                    </div>
                    <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                        <div class="text-[10px] uppercase tracking-wider text-stone-400">SpO2</div>
                        <div class="tabular-nums-mono text-xs font-semibold text-zinc-900 mt-0.5">{{ $rec->spo2 ? $rec->spo2 . '%' : '—' }}</div>
                    </div>
                    <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                        <div class="text-[10px] uppercase tracking-wider text-stone-400">Weight</div>
                        <div class="tabular-nums-mono text-xs font-semibold text-zinc-900 mt-0.5">{{ $rec->weight_kg ? $rec->weight_kg . ' kg' : '—' }}</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-xs text-stone-700 leading-relaxed">
                    @if($rec->symptoms)
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Symptoms / Subjective</div>
                            <p>{{ $rec->symptoms }}</p>
                        </div>
                    @endif
                    @if($rec->treatment_plan)
                        <div>
                            <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-400 mb-1">Assessment &amp; Plan</div>
                            <p>{{ $rec->treatment_plan }}</p>
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="bg-white border border-stone-200/90 rounded-lg p-10 text-center text-sm text-stone-500">
                No clinical records found.
            </div>
        @endforelse
    </div>
@endsection

@push('popouts')
    @include('doctor.partials.popouts')
@endpush
