<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $invoice->invoice_number }} — Maryam Abacha Hospital, Sokoto</title>
    @vite(['resources/css/app.css'])
    <style>
        @media print { .no-print { display: none !important; } body { background: white !important; } }
    </style>
</head>
<body class="bg-[#F5F4F0] text-zinc-900 p-4 sm:p-10">
    <div class="max-w-2xl mx-auto">
        <div class="no-print mb-4 flex items-center justify-between">
            <a href="javascript:history.back()" class="text-xs font-semibold text-stone-600 hover:text-zinc-900">&larr; Back</a>
            <button onclick="window.print()" class="px-4 py-2 rounded-lg bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">
                Print Official Receipt
            </button>
        </div>

        <div class="bg-white border border-stone-300 rounded-xl p-8 shadow-sm">
            <div class="pb-5 border-b-2 border-[#0F1D1B] flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-[0.16em] text-teal-800 font-semibold">Official Hospital Receipt</div>
                    <h1 class="text-xl font-bold text-zinc-900 mt-0.5">Maryam Abacha Women &amp; Children Hospital, Sokoto</h1>
                    <div class="text-xs text-stone-500 mt-0.5">Billing &amp; Revenue Desk · Sokoto State</div>
                </div>
                <div class="text-right tabular-nums-mono">
                    <div class="text-sm font-bold text-teal-900">{{ $invoice->invoice_number }}</div>
                    <div class="text-[11px] uppercase font-semibold {{ $invoice->status === 'unpaid' ? 'text-rose-700' : 'text-emerald-700' }}">
                        {{ strtoupper($invoice->status) }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 py-5 border-b border-stone-200 text-xs">
                <div>
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Billed To</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-0.5">{{ $invoice->patient->name }}</div>
                    <div class="tabular-nums-mono text-stone-600">{{ $invoice->patient->patientProfile?->mrn }}</div>
                </div>
                <div class="text-right">
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Issued / Method</div>
                    <div class="tabular-nums-mono text-zinc-900 font-medium mt-0.5">{{ $invoice->issued_at->format('M j, Y') }}</div>
                    <div class="uppercase text-teal-800 font-semibold">{{ $invoice->payment_method }}</div>
                </div>
            </div>

            <div class="py-6">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                        <tr class="border-b border-stone-200 text-stone-400 uppercase text-[10px]">
                            <th class="py-2">Service Description</th>
                            <th class="py-2">Category</th>
                            <th class="py-2 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="border-b border-stone-100">
                            <td class="py-3.5 font-semibold text-zinc-900">{{ $invoice->description }}</td>
                            <td class="py-3.5 capitalize text-stone-600">{{ $invoice->category }}</td>
                            <td class="py-3.5 text-right tabular-nums-mono font-bold text-zinc-900">&#8358;{{ number_format((float) $invoice->amount, 2) }}</td>
                        </tr>
                    </tbody>
                </table>
                <div class="mt-4 flex justify-end">
                    <div class="w-60 p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 flex items-center justify-between text-sm">
                        <span class="font-semibold text-zinc-700">Total</span>
                        <span class="tabular-nums-mono font-bold text-zinc-900">&#8358;{{ number_format((float) $invoice->amount, 2) }}</span>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-stone-200 text-[11px] text-stone-500 flex items-center justify-between">
                <span>Maryam Abacha Women &amp; Children Hospital, Sokoto</span>
                <span class="tabular-nums-mono">{{ $invoice->paid_at ? 'Settled ' . $invoice->paid_at->format('M j, Y') : 'Pending Settlement' }}</span>
            </div>
        </div>
    </div>
</body>
</html>
