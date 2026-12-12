@extends('layouts.app')

@section('title', 'Profile & Emergency Info')
@section('page_title', 'Patient Profile & Emergency Details')
@section('page_subtitle', 'Keep your allergies, insurance, and emergency contacts current for your care team.')

@section('content')
    <div class="max-w-3xl bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 bg-[#FAF9F6] flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">{{ $patient->name }}</h2>
                <p class="tabular-nums-mono text-xs text-teal-800 mt-0.5">{{ $patient->patientProfile?->mrn }}</p>
            </div>
            <div class="text-right text-xs text-stone-500">
                <div>DOB: <span class="tabular-nums-mono text-zinc-800">{{ $patient->patientProfile?->date_of_birth?->format('M j, Y') ?? '—' }}</span></div>
            </div>
        </div>

        <form method="POST" action="{{ route('patient.profile.update') }}" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $patient->name) }}" required
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone', $patient->phone) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Blood Group</label>
                    <select name="blood_group"
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="">Unknown</option>
                        @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $bg)
                            <option value="{{ $bg }}" @selected(old('blood_group', $patient->patientProfile?->blood_group) === $bg)>{{ $bg }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Insurance Provider</label>
                    <input type="text" name="insurance_provider" value="{{ old('insurance_provider', $patient->patientProfile?->insurance_provider) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Emergency Contact Name</label>
                    <input type="text" name="emergency_contact_name" value="{{ old('emergency_contact_name', $patient->patientProfile?->emergency_contact_name) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Emergency Contact Phone</label>
                    <input type="text" name="emergency_contact_phone" value="{{ old('emergency_contact_phone', $patient->patientProfile?->emergency_contact_phone) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Known Allergies</label>
                <textarea name="allergies" rows="2"
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">{{ old('allergies', $patient->patientProfile?->allergies) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Chronic Conditions</label>
                <textarea name="chronic_conditions" rows="2"
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">{{ old('chronic_conditions', $patient->patientProfile?->chronic_conditions) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Residential Address</label>
                <input type="text" name="address" value="{{ old('address', $patient->patientProfile?->address) }}"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
                    Save Profile
                </button>
            </div>
        </form>
    </div>
@endsection
