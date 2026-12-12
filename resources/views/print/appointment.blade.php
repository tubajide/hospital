<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Slip {{ $appointment->appointment_code }} — Maryam Abacha Hospital, Sokoto</title>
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
                Print Appointment Slip
            </button>
        </div>

        <div class="bg-white border border-stone-300 rounded-xl p-8 shadow-sm">
            <div class="pb-5 border-b-2 border-[#0F1D1B] flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-[0.16em] text-teal-800 font-semibold">Outpatient Appointment Slip</div>
                    <h1 class="text-xl font-bold text-zinc-900 mt-0.5">Maryam Abacha Women &amp; Children Hospital, Sokoto</h1>
                    <div class="text-xs text-stone-500 mt-0.5">Sultan Abubakar Way, Sokoto State</div>
                </div>
                <div class="text-right tabular-nums-mono">
                    <div class="text-sm font-bold text-teal-900">{{ $appointment->appointment_code }}</div>
                    <div class="text-[11px] uppercase text-stone-500">{{ str_replace('_', ' ', $appointment->status) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 py-5 border-b border-stone-200 text-xs">
                <div>
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Patient</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-0.5">{{ $appointment->patient->name }}</div>
                    <div class="tabular-nums-mono text-stone-600">{{ $appointment->patient->patientProfile?->mrn }}</div>
                </div>
                <div class="text-right">
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Attending Physician</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-0.5">{{ $appointment->doctor->name }}</div>
                    <div class="text-stone-600">{{ $appointment->doctor->doctorProfile?->department }}</div>
                </div>
            </div>

            <div class="py-5 grid grid-cols-2 gap-4 text-xs">
                <div class="p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200">
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Date &amp; Time</div>
                    <div class="tabular-nums-mono text-sm font-semibold text-zinc-900 mt-1">{{ $appointment->scheduled_at->format('l, M j, Y · g:i A') }}</div>
                </div>
                <div class="p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200">
                    <div class="text-stone-400 uppercase text-[10px] font-semibold">Clinic Room / Suite</div>
                    <div class="text-sm font-semibold text-zinc-900 mt-1">{{ $appointment->room_number ?? 'Outpatient Reception' }}</div>
                </div>
            </div>

            <div class="text-xs text-stone-600 pb-4">
                <strong class="text-zinc-900">Reason for Visit:</strong> {{ $appointment->reason }}
            </div>

            <div class="pt-4 border-t border-stone-200 text-[11px] text-stone-500">
                Please arrive 15 minutes before your scheduled time with your MAWCH card and SOCHEMA/NHIA ID (if applicable).
            </div>
        </div>
    </div>
</body>
</html>
