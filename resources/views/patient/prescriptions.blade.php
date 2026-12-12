@extends('layouts.app')

@section('title', 'My Prescriptions')
@section('page_title', 'Prescriptions & Medications')
@section('page_subtitle', 'Review dosing instructions and submit pharmacy refill requests.')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @forelse($prescriptions as $rx)
            @php
                $rxPayload = [
                    'rx_number' => $rx->rx_number,
                    'medication' => $rx->medication_name,
                    'dosage' => $rx->dosage,
                    'frequency' => $rx->frequency,
                    'duration' => $rx->duration,
                    'instructions' => $rx->instructions ?? 'Follow standard dosing directions provided by your pharmacist.',
                    'doctor' => $rx->doctor->name,
                    'specialty' => $rx->doctor->doctorProfile?->specialty ?? '',
                    'date' => $rx->prescribed_at->format('M j, Y'),
                    'status' => $rx->status,
                    'refill_url' => route('patient.prescriptions.refill', $rx),
                ];
            @endphp
            <div class="bg-white border border-stone-200/90 rounded-lg p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="tabular-nums-mono text-[11px] font-semibold text-teal-800">{{ $rx->rx_number }}</div>
                            <h3 class="text-base font-semibold text-zinc-900 mt-0.5">{{ $rx->medication_name }}</h3>
                            <div class="text-xs text-stone-500 mt-0.5">{{ $rx->dosage }} · {{ $rx->frequency }}</div>
                        </div>
                        <x-status-badge :status="$rx->status" />
                    </div>

                    @if($rx->instructions)
                        <p class="mt-3 text-xs text-stone-600 bg-[#FAF9F6] border border-stone-200/80 rounded p-3 leading-relaxed">
                            {{ $rx->instructions }}
                        </p>
                    @endif
                </div>

                <div class="pt-3 border-t border-stone-100 flex items-center justify-between gap-2">
                    <div class="text-xs text-stone-500">
                        <span class="font-medium text-zinc-800">{{ $rx->doctor->name }}</span>
                        <span class="tabular-nums-mono text-[11px] block">{{ $rx->prescribed_at->format('M j, Y') }} · {{ $rx->duration }}</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('print.prescription', $rx) }}" target="_blank"
                           class="px-2.5 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 text-xs font-medium text-zinc-700">
                            <i class="fa-solid fa-print text-[10px]"></i>
                        </a>
                        <button type="button"
                                onclick='openRxDetail(@json($rxPayload))'
                                class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 cursor-pointer">
                            Inspect Rx
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="md:col-span-2 bg-white border border-stone-200/90 rounded-lg p-10 text-center text-sm text-stone-500">
                No prescriptions have been issued on your chart.
            </div>
        @endforelse
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-rx-detail"
                    title="Prescription Details"
                    subtitle="Verified electronic prescription record."
                    badge="Pharmacy Order">
        <div class="space-y-4">
            <div class="p-4 rounded-md bg-[#FAF9F6] border border-stone-200">
                <div id="rx-d-num" class="tabular-nums-mono text-xs font-semibold text-teal-800"></div>
                <h3 id="rx-d-med" class="text-lg font-semibold text-zinc-900 mt-0.5"></h3>
                <div id="rx-d-dosage" class="text-xs text-stone-600 mt-1"></div>
            </div>

            <div class="grid grid-cols-2 gap-3 text-xs">
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Dosing Schedule</div>
                    <div id="rx-d-freq" class="font-semibold text-zinc-900 mt-0.5"></div>
                </div>
                <div class="p-3 rounded-md border border-stone-200">
                    <div class="text-stone-400">Supply / Duration</div>
                    <div id="rx-d-dur" class="font-semibold text-zinc-900 mt-0.5"></div>
                </div>
            </div>

            <div>
                <div class="text-xs font-semibold uppercase tracking-wider text-stone-500 mb-1">Clinical Instructions</div>
                <p id="rx-d-inst" class="text-xs text-zinc-700 leading-relaxed p-3 rounded-md border border-stone-200"></p>
            </div>

            <div class="p-3 rounded-md border border-stone-200 text-xs">
                <div class="text-stone-400">Prescribing Physician</div>
                <div id="rx-d-doc" class="font-semibold text-zinc-900 mt-0.5"></div>
                <div id="rx-d-date" class="tabular-nums-mono text-stone-500 mt-0.5"></div>
            </div>
        </div>

        <x-slot:footer>
            <form id="form-request-refill" method="POST" action="" class="hidden">
                @csrf
                @method('PATCH')
                <button type="submit"
                        class="px-3.5 py-2 rounded-md bg-teal-700 hover:bg-teal-800 text-white text-xs font-semibold cursor-pointer">
                    <i class="fa-solid fa-rotate mr-1"></i> Request Refill
                </button>
            </form>
            <button type="button" data-close-popout="popout-rx-detail"
                    class="px-4 py-2 rounded-md border border-stone-300 bg-white text-xs font-semibold text-zinc-700 cursor-pointer">
                Close
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openRxDetail = function (rx) {
        document.getElementById('rx-d-num').textContent = rx.rx_number;
        document.getElementById('rx-d-med').textContent = rx.medication;
        document.getElementById('rx-d-dosage').textContent = rx.dosage;
        document.getElementById('rx-d-freq').textContent = rx.frequency;
        document.getElementById('rx-d-dur').textContent = rx.duration;
        document.getElementById('rx-d-inst').textContent = rx.instructions;
        document.getElementById('rx-d-doc').textContent = rx.doctor + (rx.specialty ? ' · ' + rx.specialty : '');
        document.getElementById('rx-d-date').textContent = 'Prescribed on ' + rx.date;

        const refillForm = document.getElementById('form-request-refill');
        if (rx.status === 'active') {
            refillForm.action = rx.refill_url;
            refillForm.classList.remove('hidden');
        } else {
            refillForm.classList.add('hidden');
        }

        window.openPopout('popout-rx-detail');
    };
</script>
@endpush
