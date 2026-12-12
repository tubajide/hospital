@extends('layouts.app')

@section('title', 'Patient Registry')
@section('page_title', 'Hospital Patient Registry')
@section('page_subtitle', 'Register new patients at intake and review master medical record numbers (MRN).')

@section('header_actions')
    <button type="button" data-open-popout="popout-add-patient"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-user-plus text-[11px]"></i>
        <span>Register Patient</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="text-xs text-stone-600">
            <span class="font-semibold text-zinc-900 tabular-nums-mono">{{ $patients->count() }}</span> registered patients
        </div>
        <form method="GET" action="{{ route('admin.patients') }}" class="flex items-center gap-2">
            <div class="relative flex-1 sm:w-72">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search by name, MAWCH MRN, or email..."
                       class="w-full pl-8 pr-3 py-1.5 text-xs border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                Search
            </button>
        </form>
    </div>

    <div class="bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-stone-200 bg-[#FAF9F6] text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                        <th class="py-3 px-4">Patient &amp; MRN</th>
                        <th class="py-3 px-4">Contact</th>
                        <th class="py-3 px-4">Demographics</th>
                        <th class="py-3 px-4">Insurance / Scheme</th>
                        <th class="py-3 px-4">Address</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @forelse($patients as $pt)
                        @php $prof = $pt->patientProfile; @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $pt->name }}</div>
                                <div class="tabular-nums-mono text-[11px] text-teal-800">{{ $prof?->mrn }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs">
                                <div class="text-zinc-800">{{ $pt->phone ?? '—' }}</div>
                                <div class="text-stone-500">{{ $pt->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-stone-600">
                                <div>{{ $prof?->gender ?? '—' }} · {{ $prof?->age() ? $prof->age() . ' yrs' : '—' }}</div>
                                <div class="tabular-nums-mono text-[11px]">Blood: <strong class="text-zinc-900">{{ $prof?->blood_group ?? '—' }}</strong></div>
                            </td>
                            <td class="py-3.5 px-4 text-xs text-zinc-700">{{ $prof?->insurance_provider ?? 'Self-Pay' }}</td>
                            <td class="py-3.5 px-4 text-xs text-stone-500 max-w-xs truncate">{{ $prof?->address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-sm text-stone-500">No patients found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-add-patient"
                    title="Register New Patient"
                    subtitle="An official MAWCH Medical Record Number will be generated automatically."
                    badge="Patient Intake"
                    size="max-w-xl">
        <form id="form-add-patient" method="POST" action="{{ route('admin.patients.store') }}" class="space-y-4">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-stone-700 mb-1">Full Legal Name</label>
                    <input type="text" name="name" required placeholder="e.g. Hafsat Muhammad"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Email</label>
                    <input type="email" name="email" required placeholder="patient@example.com"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Portal Password</label>
                    <input type="password" name="password" required placeholder="Min. 8 characters"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" placeholder="+234 803 ..."
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Date of Birth</label>
                    <input type="date" name="date_of_birth"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Gender</label>
                    <select name="gender" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="Female">Female</option>
                        <option value="Male">Male</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Blood Group</label>
                    <select name="blood_group" class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="">Unknown</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                            <option value="{{ $bg }}">{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Emergency Contact Name</label>
                    <input type="text" name="emergency_contact_name" placeholder="Next of kin"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Emergency Contact Phone</label>
                    <input type="text" name="emergency_contact_phone" placeholder="+234 ..."
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-stone-700 mb-1">Known Allergies</label>
                    <input type="text" name="allergies" placeholder="None known"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-stone-700 mb-1">Residential Address (Sokoto)</label>
                    <input type="text" name="address" placeholder="Street & area in Sokoto"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-add-patient"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-add-patient"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Create Patient Chart
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush
