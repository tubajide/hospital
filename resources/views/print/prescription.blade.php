<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prescription {{ $prescription->rx_number }} — Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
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
                Print / Save as PDF
            </button>
        </div>

        <div class="bg-white border border-stone-300 rounded-xl p-8 shadow-sm">
            <div class="pb-5 border-b-2 border-[#0F1D1B] flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-[0.16em] text-teal-800 font-semibold">Sokoto State Ministry of Health</div>
                    <h1 class="text-xl font-bold text-zinc-900 mt-0.5">Maryam Abacha Women &amp; Children Hospital, Sokoto</h1>
                    <div class="text-xs text-stone-500 mt-0.5">Sultan Abubakar Way, Sokoto · Pharmacy &amp; Dispensary</div>
                </div>
                <div class="text-right tabular-nums-mono">
                    <div class="text-xs font-bold text-teal-900">{{ $prescription->rx_number }}</div>
                    <div class="text-[11px] text-stone-500">{{ $prescription->prescribed_at->format('M j, Y') }}</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 py-5 border-b border-stone-200 text-xs">
                <div>
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Patient</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-0.5">{{ $prescription->patient->name }}</div>
                    <div class="tabular-nums-mono text-stone-600">{{ $prescription->patient->patientProfile?->mrn }}</div>
                </div>
                <div class="text-right">
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Prescribing Physician</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-0.5">{{ $prescription->doctor->name }}</div>
                    <div class="tabular-nums-mono text-stone-600">{{ $prescription->doctor->doctorProfile?->license_number }}</div>
                </div>
            </div>

            <div class="py-6">
                <div class="text-2xl font-serif font-bold text-[#0F1D1B] mb-3">&#8478;</div>
                <div class="p-5 rounded-lg bg-[#FAF9F6] border border-stone-200 space-y-2">
                    <div class="text-lg font-semibold text-zinc-900">{{ $prescription->medication_name }}</div>
                    <div class="text-sm text-zinc-700"><strong>Dosage:</strong> {{ $prescription->dosage }}</div>
                    <div class="text-sm text-zinc-700"><strong>Directions (Sig):</strong> {{ $prescription->frequency }}</div>
                    <div class="text-sm text-zinc-700"><strong>Duration / Supply:</strong> {{ $prescription->duration }}</div>
                    @if($prescription->instructions)
                        <div class="pt-2 mt-2 border-t border-stone-200 text-xs text-stone-600">
                            <strong>Clinical Notes:</strong> {{ $prescription->instructions }}
                        </div>
                    @endif
                </div>
            </div>

            <div class="pt-8 mt-4 border-t border-stone-200 flex items-end justify-between text-xs text-stone-500">
                <div>Verified Electronic Order · MAWCH-HMS</div>
                <div class="text-right">
                    <div class="w-44 border-b border-stone-400 mb-1"></div>
                    <div>{{ $prescription->doctor->name }}</div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
