@extends('layouts.app')

@section('title', 'Records & Rx Audit')
@section('page_title', 'Clinical Records & Pharmacy Audit')
@section('page_subtitle', 'Hospital-wide visibility into recent clinical documentation and issued prescriptions.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        {{-- Clinical Records --}}
        <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-900">Recent Clinical Records</h2>
                <span class="tabular-nums-mono text-xs text-stone-500">{{ $records->count() }} entries</span>
            </div>
            <div class="divide-y divide-stone-200/80">
                @forelse($records as $rec)
                    <div class="p-4 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="text-xs font-semibold text-zinc-900">{{ $rec->patient->name }}</span>
                                <x-status-badge :status="$rec->record_type" />
                            </div>
                            <span class="tabular-nums-mono text-[11px] text-stone-400">{{ $rec->recorded_at->format('M j, Y') }}</span>
                        </div>
                        <div class="text-xs font-medium text-zinc-800">{{ $rec->diagnosis }}</div>
                        <div class="text-[11px] text-stone-500">
                            Recorded by {{ $rec->doctor->name }} · BP {{ $rec->blood_pressure ?? '—' }} · HR {{ $rec->heart_rate ?? '—' }}
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-stone-500">No clinical records logged yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Prescriptions --}}
        <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200/80 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-900">Issued Prescriptions (Rx)</h2>
                <span class="tabular-nums-mono text-xs text-stone-500">{{ $prescriptions->count() }} orders</span>
            </div>
            <div class="divide-y divide-stone-200/80">
                @forelse($prescriptions as $rx)
                    <div class="p-4 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span class="tabular-nums-mono text-[11px] font-semibold text-teal-800">{{ $rx->rx_number }}</span>
                                <span class="text-xs font-semibold text-zinc-900 ml-1.5">{{ $rx->medication_name }}</span>
                            </div>
                            <x-status-badge :status="$rx->status" />
                        </div>
                        <div class="text-xs text-stone-600">
                            {{ $rx->patient->name }} · {{ $rx->dosage }} ({{ $rx->frequency }})
                        </div>
                        <div class="text-[11px] text-stone-400 tabular-nums-mono">
                            Prescribed by {{ $rx->doctor->name }} on {{ $rx->prescribed_at->format('M j, Y') }}
                        </div>
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-stone-500">No prescriptions issued yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
