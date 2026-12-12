@extends('layouts.app')

@section('title', 'Antenatal & Immunization Trackers')
@section('page_title', 'Antenatal & Immunization Trackers')
@section('page_subtitle', 'Log obstetric milestones (GA, EDD, FHR, fundal height) and pediatric vaccinations.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-milestone"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px] text-[#E5C278]"></i>
        <span>Log Milestone</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        @foreach(['all' => 'All Tracks', 'antenatal' => 'Antenatal Care', 'immunization' => 'Child Immunization'] as $key => $label)
            <a href="{{ route('doctor.milestones', ['track' => $key]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $track === $key ? 'bg-[#0F1D1B] text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="space-y-3.5">
        @forelse($milestones as $ms)
            <div class="bg-white border border-stone-200/90 rounded-xl p-5">
                <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-2 pb-3 border-b border-stone-100">
                    <div>
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="text-sm font-semibold text-zinc-900">{{ $ms->patient->name }}</span>
                            <span class="tabular-nums-mono text-[11px] text-teal-800">{{ $ms->patient->patientProfile?->mrn }}</span>
                            <x-status-badge :status="$ms->track_type" />
                            <x-status-badge :status="$ms->status" />
                        </div>
                        <h3 class="text-sm font-semibold text-zinc-900 mt-1.5">{{ $ms->milestone_title }}</h3>
                    </div>
                    <div class="tabular-nums-mono text-xs text-stone-500">{{ $ms->visit_date->format('M j, Y') }}</div>
                </div>

                @if($ms->track_type === 'antenatal')
                    <div class="grid grid-cols-2 sm:grid-cols-5 gap-2.5 my-3 text-xs">
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Gestational Age</div>
                            <div class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5">{{ $ms->gestational_weeks ? $ms->gestational_weeks . ' wks' : '—' }}</div>
                        </div>
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Est. Due Date</div>
                            <div class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5">{{ $ms->edd?->format('M j, Y') ?? '—' }}</div>
                        </div>
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Fetal HR</div>
                            <div class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5">{{ $ms->fetal_heart_rate ? $ms->fetal_heart_rate . ' bpm' : '—' }}</div>
                        </div>
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Fundal Height</div>
                            <div class="tabular-nums-mono font-semibold text-zinc-900 mt-0.5">{{ $ms->fundal_height_cm ? $ms->fundal_height_cm . ' cm' : '—' }}</div>
                        </div>
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Urine Protein</div>
                            <div class="font-semibold text-zinc-900 mt-0.5">{{ $ms->urine_protein ?? '—' }}</div>
                        </div>
                    </div>
                @else
                    <div class="grid grid-cols-2 gap-2.5 my-3 text-xs">
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Vaccine / Antigen</div>
                            <div class="font-semibold text-zinc-900 mt-0.5">{{ $ms->vaccine_name ?? '—' }}</div>
                        </div>
                        <div class="px-3 py-2 rounded bg-[#FAF9F6] border border-stone-200/80">
                            <div class="text-[10px] uppercase text-stone-400">Dose Schedule</div>
                            <div class="font-semibold text-zinc-900 mt-0.5">{{ $ms->dose_number ?? '—' }}</div>
                        </div>
                    </div>
                @endif

                @if($ms->notes)
                    <p class="text-xs text-stone-600 leading-relaxed">{{ $ms->notes }}</p>
                @endif
            </div>
        @empty
            <div class="bg-white border border-stone-200/90 rounded-xl p-10 text-center text-sm text-stone-500">
                No milestones logged yet.
            </div>
        @endforelse
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-new-milestone" title="Log Antenatal or Immunization Milestone" subtitle="Updates the patient's longitudinal care timeline." badge="Care Tracker" size="max-w-xl">
        <form id="form-new-ms" method="POST" action="{{ route('doctor.milestones.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Patient</label>
                    <select name="patient_id" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="">Select patient...</option>
                        @foreach($patients as $pt)
                            <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Care Track</label>
                    <select name="track_type" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="antenatal">Antenatal Care</option>
                        <option value="immunization">Child Immunization</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Milestone Title</label>
                <input type="text" name="milestone_title" required placeholder="e.g. 32-Week Antenatal Visit or Pentavalent Dose 2"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Visit / Due Date</label>
                    <input type="date" name="visit_date" value="{{ now()->toDateString() }}" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Status</label>
                    <select name="status" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="completed">Completed</option>
                        <option value="scheduled">Scheduled (Upcoming)</option>
                    </select>
                </div>
            </div>

            <div class="p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 space-y-3">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-500">Antenatal Metrics (Optional)</div>
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5">
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">GA (weeks)</label>
                        <input type="number" name="gestational_weeks" placeholder="28" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">EDD</label>
                        <input type="date" name="edd" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Fetal HR (bpm)</label>
                        <input type="number" name="fetal_heart_rate" placeholder="142" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Fundal Ht (cm)</label>
                        <input type="number" step="0.1" name="fundal_height_cm" placeholder="28.5" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                    <div class="col-span-2">
                        <label class="block text-[11px] text-stone-600 mb-1">Urine Protein</label>
                        <input type="text" name="urine_protein" placeholder="Negative / Trace" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                </div>
            </div>

            <div class="p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 space-y-3">
                <div class="text-[11px] font-semibold uppercase tracking-wider text-stone-500">Immunization Details (Optional)</div>
                <div class="grid grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Vaccine Name</label>
                        <input type="text" name="vaccine_name" placeholder="e.g. Pentavalent / Measles" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                    <div>
                        <label class="block text-[11px] text-stone-600 mb-1">Dose</label>
                        <input type="text" name="dose_number" placeholder="e.g. Dose 2 / Booster" class="w-full px-2.5 py-1.5 text-sm bg-white border border-stone-300 rounded">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Clinical Notes</label>
                <textarea name="notes" rows="2" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md"></textarea>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-milestone" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-new-ms" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Save Milestone</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush
