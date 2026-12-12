@extends('layouts.app')

@section('title', 'Care Timeline & Lab Orders')
@section('page_title', 'Antenatal / Immunization Timeline & Labs')
@section('page_subtitle', 'Track your care milestones, upcoming visits, and diagnostic lab progress.')

@section('content')
    <div class="grid grid-cols-1 xl:grid-cols-12 gap-6">
        {{-- Left 7 cols: Visual Care Timeline --}}
        <div class="xl:col-span-7 bg-white border border-stone-200/90 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6]">
                <h2 class="text-sm font-semibold text-zinc-900">Care Milestones Timeline</h2>
                <p class="text-xs text-stone-500 mt-0.5">Recorded antenatal checkups and childhood immunization doses.</p>
            </div>
            <div class="p-5">
                @forelse($milestones as $ms)
                    <div class="relative pl-7 pb-6 last:pb-0 border-l-2 {{ $ms->status === 'completed' ? 'border-teal-600' : 'border-stone-200' }}">
                        <span class="absolute -left-[9px] top-0.5 w-4 h-4 rounded-full border-2 border-white {{ $ms->status === 'completed' ? 'bg-teal-600' : 'bg-amber-400' }}"></span>
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <div class="flex items-center gap-2">
                                <x-status-badge :status="$ms->track_type" />
                                <x-status-badge :status="$ms->status" />
                            </div>
                            <span class="tabular-nums-mono text-[11px] text-stone-500">{{ $ms->visit_date->format('M j, Y') }}</span>
                        </div>
                        <h3 class="text-sm font-semibold text-zinc-900 mt-2">{{ $ms->milestone_title }}</h3>
                        @if($ms->track_type === 'antenatal')
                            <div class="mt-2 flex flex-wrap gap-3 tabular-nums-mono text-[11px] text-stone-600 bg-[#FAF9F6] border border-stone-200/80 px-3 py-1.5 rounded-md">
                                @if($ms->gestational_weeks)<span>GA: <strong>{{ $ms->gestational_weeks }} wks</strong></span>@endif
                                @if($ms->fetal_heart_rate)<span>FHR: <strong>{{ $ms->fetal_heart_rate }} bpm</strong></span>@endif
                                @if($ms->fundal_height_cm)<span>Fundal: <strong>{{ $ms->fundal_height_cm }} cm</strong></span>@endif
                                @if($ms->edd)<span>EDD: <strong>{{ $ms->edd->format('M j, Y') }}</strong></span>@endif
                            </div>
                        @elseif($ms->vaccine_name)
                            <div class="mt-1.5 text-xs font-medium text-teal-800">{{ $ms->vaccine_name }} · {{ $ms->dose_number }}</div>
                        @endif
                        @if($ms->notes)
                            <p class="text-xs text-stone-600 mt-2 leading-relaxed">{{ $ms->notes }}</p>
                        @endif
                    </div>
                @empty
                    <div class="py-10 text-center text-xs text-stone-500">No care milestones recorded yet.</div>
                @endforelse
            </div>
        </div>

        {{-- Right 5 cols: Lab & Ultrasound Orders --}}
        <div class="xl:col-span-5 bg-white border border-stone-200/90 rounded-xl overflow-hidden self-start">
            <div class="px-5 py-4 border-b border-stone-200/80 bg-[#FAF9F6]">
                <h2 class="text-sm font-semibold text-zinc-900">Laboratory &amp; Imaging Orders</h2>
                <p class="text-xs text-stone-500 mt-0.5">Live status of tests ordered by your physician.</p>
            </div>
            <div class="divide-y divide-stone-100">
                @forelse($labOrders as $order)
                    <div class="p-4 space-y-2">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <div class="tabular-nums-mono text-[11px] font-semibold text-teal-800">{{ $order->order_code }}</div>
                                <div class="text-sm font-semibold text-zinc-900">{{ $order->test_name }}</div>
                            </div>
                            <x-status-badge :status="$order->status" />
                        </div>
                        <div class="text-[11px] text-stone-500">
                            Ordered {{ $order->ordered_at->format('M j, Y') }} by {{ $order->doctor->name }}
                        </div>
                        @if($order->result_summary)
                            <div class="p-3 rounded-lg bg-[#FAF9F6] border border-stone-200/80 text-xs text-zinc-800 leading-relaxed">
                                {{ $order->result_summary }}
                            </div>
                        @endif
                    </div>
                @empty
                    <div class="p-8 text-center text-xs text-stone-500">No laboratory or imaging orders on file.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
