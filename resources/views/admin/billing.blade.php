@extends('layouts.app')

@section('title', 'Billing & Claims')
@section('page_title', 'Billing, Receipts & SOCHEMA Claims')
@section('page_subtitle', 'Issue patient invoices, track payments, and record Sokoto Maternal Waivers.')

@section('header_actions')
    <a href="{{ route('admin.export', 'billing') }}"
       class="hidden sm:inline-flex items-center gap-1.5 px-3 py-2 rounded-lg border border-stone-300 bg-white hover:bg-stone-50 text-xs font-semibold text-zinc-800">
        <i class="fa-solid fa-file-csv text-teal-700"></i>
        <span>Export CSV</span>
    </a>
    <button type="button" data-open-popout="popout-new-invoice"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px] text-[#E5C278]"></i>
        <span>New Invoice</span>
    </button>
@endsection

@section('content')
    {{-- Revenue Summary --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Collected / Paid</div>
            <div class="mt-2 text-2xl font-semibold text-emerald-700 tabular-nums-mono">&#8358;{{ number_format((float) $totals['collected'], 0) }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Outstanding Unpaid</div>
            <div class="mt-2 text-2xl font-semibold text-rose-700 tabular-nums-mono">&#8358;{{ number_format((float) $totals['outstanding'], 0) }}</div>
        </div>
        <div class="bg-white border border-stone-200/90 rounded-xl p-4">
            <div class="text-xs text-stone-500">Maternal State Waivers</div>
            <div class="mt-2 text-2xl font-semibold text-teal-800 tabular-nums-mono">&#8358;{{ number_format((float) $totals['waived'], 0) }}</div>
        </div>
    </div>

    {{-- Filter Strip --}}
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        @foreach(['all' => 'All Invoices', 'unpaid' => 'Unpaid', 'paid' => 'Paid', 'waived' => 'Waived'] as $key => $label)
            <a href="{{ route('admin.billing', ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $status === $key ? 'bg-[#0F1D1B] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Invoice &amp; Date</th>
                        <th class="py-3 px-4">Patient</th>
                        <th class="py-3 px-4">Description</th>
                        <th class="py-3 px-4">Amount / Scheme</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-xs">
                    @forelse($invoices as $inv)
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono font-semibold text-teal-800">{{ $inv->invoice_number }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $inv->issued_at->format('M j, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $inv->patient->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $inv->patient->patientProfile?->mrn }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-xs">
                                <div class="text-zinc-800 font-medium">{{ $inv->description }}</div>
                                <div class="text-[11px] text-stone-400 capitalize mt-0.5">{{ $inv->category }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono font-semibold text-zinc-900">&#8358;{{ number_format((float) $inv->amount, 0) }}</div>
                                <div class="mt-0.5"><x-status-badge :status="$inv->payment_method" /></div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$inv->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap space-x-1.5">
                                @if($inv->status === 'unpaid')
                                    <form method="POST" action="{{ route('admin.billing.update', $inv) }}" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="paid">
                                        <input type="hidden" name="payment_method" value="{{ $inv->payment_method }}">
                                        <button type="submit" class="px-2.5 py-1.5 rounded bg-emerald-700 hover:bg-emerald-800 text-white font-semibold cursor-pointer">
                                            Mark Paid
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('print.invoice', $inv) }}" target="_blank"
                                   class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded border border-stone-300 bg-white hover:border-teal-700 text-zinc-700 font-medium">
                                    <i class="fa-solid fa-print text-[10px]"></i> Receipt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-stone-500">No invoices found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-new-invoice"
                    title="Issue Patient Invoice"
                    subtitle="Create a billing entry for consultation, lab, pharmacy, or ward care."
                    badge="Billing Desk">
        <form id="form-new-invoice" method="POST" action="{{ route('admin.billing.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Patient</label>
                <select name="patient_id" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                    <option value="">Select patient...</option>
                    @foreach($patients as $pt)
                        <option value="{{ $pt->id }}">{{ $pt->name }} ({{ $pt->patientProfile?->mrn }})</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Category</label>
                    <select name="category" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="consultation">Consultation</option>
                        <option value="laboratory">Laboratory</option>
                        <option value="pharmacy">Pharmacy</option>
                        <option value="maternity">Maternity</option>
                        <option value="ward">Ward / Inpatient</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Amount (&#8358;)</label>
                    <input type="number" name="amount" required min="0" placeholder="5000"
                           class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Description</label>
                <input type="text" name="description" required placeholder="e.g. Antenatal Ultrasound & PCV Panel"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Payment Method / Scheme</label>
                    <select name="payment_method" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="cash">Cash</option>
                        <option value="transfer">Bank Transfer</option>
                        <option value="sochema">SOCHEMA</option>
                        <option value="nhia">NHIA</option>
                        <option value="waiver">Sokoto Maternal Waiver</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Status</label>
                    <select name="status" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="unpaid">Unpaid</option>
                        <option value="paid">Paid</option>
                        <option value="waived">Waived</option>
                    </select>
                </div>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-invoice" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-new-invoice" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Issue Invoice</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush
