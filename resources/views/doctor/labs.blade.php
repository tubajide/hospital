@extends('layouts.app')

@section('title', 'Lab & Imaging Orders')
@section('page_title', 'Laboratory & Imaging Orders')
@section('page_subtitle', 'Order diagnostic panels, obstetric ultrasounds, and post verified results.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-lab"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-microscope text-[11px] text-[#E5C278]"></i>
        <span>New Lab Order</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        @foreach(['all' => 'All Orders', 'ordered' => 'Ordered', 'sample_collected' => 'Sample Collected', 'completed' => 'Completed'] as $key => $label)
            <a href="{{ route('doctor.labs', ['status' => $key]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $status === $key ? 'bg-[#0F1D1B] text-white' : 'bg-stone-100 text-stone-600' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Order &amp; Date</th>
                        <th class="py-3 px-4">Patient</th>
                        <th class="py-3 px-4">Test / Modality</th>
                        <th class="py-3 px-4">Priority / Status</th>
                        <th class="py-3 px-4 text-right">Result</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-xs">
                    @forelse($orders as $order)
                        @php
                            $payload = [
                                'code' => $order->order_code,
                                'patient' => $order->patient->name,
                                'test' => $order->test_name,
                                'status' => $order->status,
                                'result' => $order->result_summary ?? '',
                                'update_url' => route('doctor.labs.update', $order),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono font-semibold text-teal-800">{{ $order->order_code }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $order->ordered_at->format('M j, Y') }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $order->patient->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-stone-500">{{ $order->patient->patientProfile?->mrn }}</div>
                            </td>
                            <td class="py-3.5 px-4 max-w-sm">
                                <div class="font-semibold text-zinc-900">{{ $order->test_name }}</div>
                                <div class="mt-1"><x-status-badge :status="$order->category" /></div>
                                @if($order->result_summary)
                                    <p class="text-[11px] text-stone-600 mt-1 line-clamp-2">{{ $order->result_summary }}</p>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap space-x-1">
                                <x-status-badge :status="$order->priority" />
                                <x-status-badge :status="$order->status" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button" onclick='openLabResult(@json($payload))'
                                        class="px-3 py-1.5 rounded border border-stone-300 bg-white hover:border-teal-700 text-zinc-700 font-medium cursor-pointer">
                                    Update / Post Result
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-stone-500">No lab orders found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-new-lab" title="Order Lab or Imaging Test" subtitle="Request diagnostics from the Central Laboratory or Ultrasound Suite." badge="Diagnostics">
        <form id="form-new-lab" method="POST" action="{{ route('doctor.labs.store') }}" class="space-y-4">
            @csrf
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
                <label class="block text-xs font-medium text-stone-700 mb-1">Test / Scan Name</label>
                <input type="text" name="test_name" required placeholder="e.g. PCV, Urinalysis, Obstetric Ultrasound"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Category</label>
                    <select name="category" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="hematology">Hematology</option>
                        <option value="urinalysis">Urinalysis</option>
                        <option value="microbiology">Microbiology</option>
                        <option value="imaging">Imaging / Ultrasound</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Priority</label>
                    <select name="priority" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="routine">Routine</option>
                        <option value="urgent">Urgent / STAT</option>
                    </select>
                </div>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-lab" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-new-lab" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Submit Order</button>
        </x-slot:footer>
    </x-slide-popout>

    <x-slide-popout id="popout-lab-result" title="Update Lab Order &amp; Findings" subtitle="Completed results automatically notify the patient." badge="Lab Result">
        <div class="mb-4 p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 text-xs">
            <div id="lr-code" class="tabular-nums-mono font-bold text-teal-800"></div>
            <div id="lr-test" class="text-sm font-semibold text-zinc-900 mt-0.5"></div>
            <div id="lr-patient" class="text-stone-500 mt-0.5"></div>
        </div>
        <form id="form-lab-result" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Order Status</label>
                <select id="lr-status" name="status" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                    <option value="ordered">Ordered</option>
                    <option value="sample_collected">Sample Collected</option>
                    <option value="completed">Completed (Release Result)</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Result Summary &amp; Clinical Impression</label>
                <textarea id="lr-summary" name="result_summary" rows="4" placeholder="Enter verified laboratory values or ultrasound findings..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md"></textarea>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-lab-result" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-lab-result" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Save Result</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openLabResult = function (o) {
        document.getElementById('form-lab-result').action = o.update_url;
        document.getElementById('lr-code').textContent = o.code;
        document.getElementById('lr-test').textContent = o.test;
        document.getElementById('lr-patient').textContent = o.patient;
        document.getElementById('lr-status').value = o.status;
        document.getElementById('lr-summary').value = o.result;
        window.openPopout('popout-lab-result');
    };
</script>
@endpush
