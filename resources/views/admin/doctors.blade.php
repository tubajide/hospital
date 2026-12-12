@extends('layouts.app')

@section('title', 'Doctors & Staff')
@section('page_title', 'Doctors & Clinical Staff')
@section('page_subtitle', 'Onboard physicians, assign hospital wings, and manage duty availability.')

@section('header_actions')
    <button type="button" data-open-popout="popout-add-doctor"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-plus text-[11px]"></i>
        <span>Add Physician</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            <a href="{{ route('admin.doctors', ['department' => 'all', 'q' => $search]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium {{ $department === 'all' ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                All Units
            </a>
            @foreach($departments as $dept)
                <a href="{{ route('admin.doctors', ['department' => $dept, 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium {{ $department === $dept ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                    {{ $dept }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.doctors') }}" class="flex items-center gap-2">
            <input type="hidden" name="department" value="{{ $department }}">
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search doctor or MDCN license..."
                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                Filter
            </button>
        </form>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Physician</th>
                        <th class="py-3 px-4">Specialty &amp; Unit</th>
                        <th class="py-3 px-4">License / Suite</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Manage</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($doctors as $doc)
                        @php
                            $prof = $doc->doctorProfile;
                            $editPayload = [
                                'name' => $doc->name,
                                'phone' => $doc->phone ?? '',
                                'specialty' => $prof?->specialty ?? '',
                                'department' => $prof?->department ?? '',
                                'room_number' => $prof?->room_number ?? '',
                                'status' => $prof?->status ?? 'available',
                                'update_url' => route('admin.doctors.update', $doc),
                            ];
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $doc->name }}</div>
                                <div class="text-xs text-stone-500">{{ $doc->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="text-xs font-semibold text-teal-800">{{ $prof?->specialty }}</div>
                                <div class="text-xs text-stone-500">{{ $prof?->department }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="tabular-nums-mono text-xs text-zinc-800">{{ $prof?->license_number }}</div>
                                <div class="text-[11px] text-stone-500">{{ $prof?->room_number ?? 'Unassigned' }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <x-status-badge :status="$prof?->status ?? 'available'" />
                            </td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                <button type="button"
                                        onclick='openEditDoctor(@json($editPayload))'
                                        class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:border-teal-700 hover:text-teal-800 text-xs font-medium text-zinc-700 cursor-pointer">
                                    <i class="fa-solid fa-pen-to-square text-[10px] mr-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-stone-500">No physicians found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    {{-- Add New Physician Slide-Over --}}
    <x-slide-popout id="popout-add-doctor"
                    title="Onboard New Physician"
                    subtitle="Create login credentials and clinical unit profile."
                    badge="Staff Onboarding"
                    size="max-w-xl">
        <form id="form-add-doctor" method="POST" action="{{ route('admin.doctors.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-stone-700 mb-1">Full Name &amp; Title</label>
                    <input type="text" name="name" required placeholder="e.g. Dr. Sadiya Umar-Sokoto"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Hospital Email</label>
                    <input type="email" name="email" required placeholder="name@mawch-sokoto.org"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Temporary Password</label>
                    <input type="password" name="password" required placeholder="Min. 8 characters"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="+234 803 ..."
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">MDCN License No.</label>
                    <input type="text" name="license_number" required placeholder="MDCN-65201-SK"
                           class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Specialty</label>
                    <input type="text" name="specialty" required placeholder="e.g. Obstetrics & Gynecology"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Department / Wing</label>
                    <input type="text" name="department" required placeholder="e.g. Maternity & Antenatal Wing"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Suite / Clinic Room</label>
                    <input type="text" name="room_number" placeholder="Antenatal Suite 105"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Initial Duty Status</label>
                    <select name="status" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="available">Available</option>
                        <option value="in_consultation">In Consultation</option>
                        <option value="on_rounds">On Rounds</option>
                        <option value="off_duty">Off Duty</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Years Experience</label>
                    <input type="number" name="years_experience" value="5" min="0" required
                           class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Consultation Fee (&#8358;)</label>
                    <input type="number" name="consultation_fee" value="4500" min="0" required
                           class="w-full px-3 py-2 text-sm tabular-nums-mono border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Clinical Bio (Optional)</label>
                <textarea name="bio" rows="2" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700"></textarea>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-add-doctor"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-add-doctor"
                    class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
                Create Physician Account
            </button>
        </x-slot:footer>
    </x-slide-popout>

    {{-- Edit Physician Slide-Over --}}
    <x-slide-popout id="popout-edit-doctor"
                    title="Update Physician Details"
                    subtitle="Adjust department assignment, clinic suite, or duty status."
                    badge="Staff Record">
        <form id="form-edit-doctor" method="POST" action="" class="space-y-4">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Full Name</label>
                <input type="text" id="ed-doc-name" name="name" required
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Phone</label>
                <input type="text" id="ed-doc-phone" name="phone"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Specialty</label>
                <input type="text" id="ed-doc-spec" name="specialty" required
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Department</label>
                <input type="text" id="ed-doc-dept" name="department" required
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Suite / Room</label>
                    <input type="text" id="ed-doc-room" name="room_number"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Duty Status</label>
                    <select id="ed-doc-status" name="status" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="available">Available</option>
                        <option value="in_consultation">In Consultation</option>
                        <option value="on_rounds">On Rounds</option>
                        <option value="off_duty">Off Duty</option>
                    </select>
                </div>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-edit-doctor"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Close
            </button>
            <button type="submit" form="form-edit-doctor"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Save Changes
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush

@push('scripts')
<script>
    window.openEditDoctor = function (doc) {
        document.getElementById('form-edit-doctor').action = doc.update_url;
        document.getElementById('ed-doc-name').value = doc.name;
        document.getElementById('ed-doc-phone').value = doc.phone;
        document.getElementById('ed-doc-spec').value = doc.specialty;
        document.getElementById('ed-doc-dept').value = doc.department;
        document.getElementById('ed-doc-room').value = doc.room_number;
        document.getElementById('ed-doc-status').value = doc.status;
        window.openPopout('popout-edit-doctor');
    };
</script>
@endpush
