@extends('layouts.app')

@section('title', 'Prescriptions (Rx)')
@section('page_title', 'Electronic Prescriptions (Rx)')
@section('page_subtitle', 'Issue new medication orders and review patient refill requests.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-rx"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px]"></i>
        <span>New Prescription</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        @foreach(['all' => 'All Orders', 'active' => 'Active', 'refill_requested' => 'Refill Requested', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route('doctor.prescriptions', ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $status === $key ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Rx Number &amp; Date</th>
                        <th class="py-3 px-4">Patient</th>
                        <th class="py-3 px-4">Medication &amp; Sig</th>
                        <th class="py-3 px-4">Duration</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($prescriptions as $rx)
                        <tr class="hover:bg-[#FAF9F6] transition-colors">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono text-xs font-semibold text-teal-800">{{ $rx->rx_number }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $rx->prescribed_at->format('M j, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $rx->patient->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $rx->patient->patientProfile?->mrn }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-sm">
                                <div class="font-semibold text-zinc-900">{{ $rx->medication_name }} <span class="font-normal text-stone-500">· {{ $rx->dosage }}</span></div>
                                <div class="text-xs text-stone-600 mt-0.5">{{ $rx->frequency }}</div>
                                @if($rx->instructions)
                                    <div class="text-[11px] text-stone-500 mt-0.5 line-clamp-1">{{ $rx->instructions }}</div>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-stone-700">{{ $rx->duration }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$rx->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                <a href="{{ route('print.prescription', $rx) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-stone-300 bg-white hover:border-teal-700 text-xs font-medium text-stone-700">
                                    <i class="fa-solid fa-print text-[10px]"></i> Print
                                </a>
                                @if($rx->status === 'refill_requested')
                                    <form method="POST" action="{{ route('doctor.prescriptions.status', $rx) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="active">
                                        <button type="submit" class="px-2.5 py-1.5 rounded bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold cursor-pointer">
                                            Approve Refill
                                        </button>
                                    </form>
                                @elseif($rx->status === 'active')
                                    <form method="POST" action="{{ route('doctor.prescriptions.status', $rx) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="px-2.5 py-1.5 rounded border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-stone-700 cursor-pointer">
                                            Mark Completed
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-stone-400">Archived</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm text-stone-500">No prescriptions found for this filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    @include('doctor.partials.popouts')
@endpush
