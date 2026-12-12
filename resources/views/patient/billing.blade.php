@extends('layouts.app')

@section('title', 'Billing & Receipts')
@section('page_title', 'Billing, SOCHEMA Coverage & Receipts')
@section('page_subtitle', 'Review hospital invoices and print official payment receipts.')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Total Paid / Covered</div>
            <div class="mt-2 text-2xl font-semibold text-emerald-700 tabular-nums-mono">&#8358;{{ number_format((float) $totals['paid'], 0) }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Outstanding Balance</div>
            <div class="mt-2 text-2xl font-semibold text-rose-700 tabular-nums-mono">&#8358;{{ number_format((float) $totals['unpaid'], 0) }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Active Health Scheme</div>
            <div class="mt-2 text-sm font-semibold text-zinc-900">{{ $patient->patientProfile?->insurance_provider ?? 'Self-Pay' }}</div>
        </div>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Invoice &amp; Date</th>
                        <th class="py-3 px-4">Service Description</th>
                        <th class="py-3 px-4">Amount &amp; Scheme</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Receipt</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-xs">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono font-semibold text-teal-800">{{ $inv->invoice_number }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $inv->issued_at->format('M j, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-sm">
                                <div class="font-semibold text-zinc-900">{{ $inv->description }}</div>
                                <div class="text-[11px] text-stone-400 capitalize">{{ $inv->category }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono font-semibold text-zinc-900">&#8358;{{ number_format((float) $inv->amount, 0) }}</div>
                                <div class="mt-0.5"><x-status-badge :status="$inv->payment_method" /></div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$inv->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <a href="{{ route('print.invoice', $inv) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 text-zinc-700 font-semibold">
                                    <i class="fa-solid fa-print text-[10px]"></i> Print Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-stone-500">No billing records on file.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
