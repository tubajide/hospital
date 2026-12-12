@extends('layouts.app')

@section('title', 'Pharmacy Stock')
@section('page_title', 'Pharmacy Inventory & Stock Alerts')
@section('page_subtitle', 'Track essential maternal and pediatric medications and reorder thresholds.')

@section('header_actions')
    <button type="button" data-open-popout="popout-add-med"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px] text-[#E5C278]"></i>
        <span>Add Medication</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-1.5">
            <a href="{{ route('admin.pharmacy', ['filter' => 'all']) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $filter === 'all' ? 'bg-[#0F1D1B] text-white' : 'bg-stone-100 text-stone-600' }}">
                All Stock
            </a>
            <a href="{{ route('admin.pharmacy', ['filter' => 'low']) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $filter === 'low' ? 'bg-rose-700 text-white' : 'bg-rose-50 text-rose-800 border border-rose-200' }}">
                Low Stock Alerts ({{ $lowStockCount }})
            </a>
        </div>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">SKU &amp; Medication</th>
                        <th class="py-3 px-4">Category / Form</th>
                        <th class="py-3 px-4">In Stock</th>
                        <th class="py-3 px-4">Unit Price</th>
                        <th class="py-3 px-4">Expiry</th>
                        <th class="py-3 px-4 text-right">Adjust</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-xs">
                    @foreach($medications as $med)
                        @php
                            $medPayload = [
                                'name' => $med->name,
                                'sku' => $med->sku,
                                'stock' => $med->stock_quantity,
                                'reorder' => $med->reorder_level,
                                'price' => $med->unit_price,
                                'update_url' => route('admin.pharmacy.update', $med),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $med->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-teal-800">{{ $med->sku }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-stone-600">
                                <div>{{ $med->category }}</div>
                                <div class="text-[11px] text-stone-400">{{ $med->form }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="tabular-nums-mono font-semibold {{ $med->isLowStock() ? 'text-rose-700' : 'text-zinc-900' }}">
                                    {{ $med->stock_quantity }}
                                </span>
                                <span class="text-[11px] text-stone-400">/ min {{ $med->reorder_level }}</span>
                                @if($med->isLowStock())
                                    <span class="ml-1.5 inline-flex items-center px-1.5 py-0.5 rounded bg-rose-50 text-rose-800 border border-rose-200 text-[10px] font-semibold">Low</span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap tabular-nums-mono text-zinc-800">&#8358;{{ number_format((float) $med->unit_price, 0) }}</td>
                            <td class="py-3.5 px-4 whitespace-nowrap tabular-nums-mono text-stone-500">{{ $med->expiry_date?->format('M Y') ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button" onclick='openStockEditor(@json($medPayload))'
                                        class="px-3 py-1.5 rounded border border-stone-300 bg-white hover:border-teal-700 text-zinc-700 font-medium cursor-pointer">
                                    Update Stock
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-add-med" title="Add Medication to Dispensary" subtitle="Register a new drug item in pharmacy inventory." badge="Pharmacy">
        <form id="form-add-med" method="POST" action="{{ route('admin.pharmacy.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">SKU Code</label>
                    <input type="text" name="sku" required placeholder="DRG-107" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Form</label>
                    <input type="text" name="form" required placeholder="Tablet / Syrup" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Medication Name &amp; Strength</label>
                <input type="text" name="name" required placeholder="e.g. Paracetamol 120mg/5mL" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Category</label>
                <input type="text" name="category" required placeholder="e.g. Pediatric Analgesic" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div class="grid grid-cols-3 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Stock Qty</label>
                    <input type="number" name="stock_quantity" required min="0" value="100" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Reorder Min</label>
                    <input type="number" name="reorder_level" required min="1" value="25" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Price (&#8358;)</label>
                    <input type="number" name="unit_price" required min="0" value="250" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Expiry Date</label>
                <input type="date" name="expiry_date" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-add-med" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-add-med" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Save Medication</button>
        </x-slot:footer>
    </x-slide-popout>

    <x-slide-popout id="popout-edit-stock" title="Update Stock Levels" subtitle="Adjust dispensary stock quantity or reorder threshold." badge="Inventory">
        <div class="mb-4 p-3.5 rounded-lg bg-[#FAF9F6] border border-stone-200 text-xs">
            <div id="st-sku" class="tabular-nums-mono font-bold text-teal-800"></div>
            <div id="st-name" class="text-sm font-semibold text-zinc-900 mt-0.5"></div>
        </div>
        <form id="form-edit-stock" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Current Stock Quantity</label>
                <input type="number" id="st-qty" name="stock_quantity" required min="0" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Reorder Alert Threshold</label>
                <input type="number" id="st-reorder" name="reorder_level" required min="1" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Unit Price (&#8358;)</label>
                <input type="number" id="st-price" name="unit_price" required min="0" step="0.01" class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md">
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-edit-stock" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-edit-stock" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Save Stock</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openStockEditor = function (med) {
        document.getElementById('form-edit-stock').action = med.update_url;
        document.getElementById('st-sku').textContent = med.sku;
        document.getElementById('st-name').textContent = med.name;
        document.getElementById('st-qty').value = med.stock;
        document.getElementById('st-reorder').value = med.reorder;
        document.getElementById('st-price').value = med.price;
        window.openPopout('popout-edit-stock');
    };
</script>
@endpush
