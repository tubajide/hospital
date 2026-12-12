@extends('layouts.app')

@section('title', 'Duty & Profile')
@section('page_title', 'Physician Duty & Profile')
@section('page_subtitle', 'Manage your clinical availability status, suite assignment, and credentials.')

@section('content')
    <div class="max-w-3xl bg-white border border-stone-200/90 rounded-lg overflow-hidden">
        <div class="px-6 py-4 border-b border-stone-200 bg-[#FAF9F6] flex items-center justify-between">
            <div>
                <h2 class="text-sm font-semibold text-zinc-900">{{ $doctor->name }}</h2>
                <p class="tabular-nums-mono text-xs text-stone-500 mt-0.5">License: {{ $doctor->doctorProfile?->license_number }}</p>
            </div>
            <x-status-badge :status="$doctor->doctorProfile?->status ?? 'available'" />
        </div>

        <form method="POST" action="{{ route('doctor.profile.update') }}" class="p-6 space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Full Name &amp; Title</label>
                    <input type="text" name="name" value="{{ old('name', $doctor->name) }}" required
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Direct Phone / Pager</label>
                    <input type="text" name="phone" value="{{ old('phone', $doctor->phone) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Specialty</label>
                    <input type="text" name="specialty" value="{{ old('specialty', $doctor->doctorProfile?->specialty) }}" required
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Department / Wing</label>
                    <input type="text" name="department" value="{{ old('department', $doctor->doctorProfile?->department) }}" required
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Suite / Room Number</label>
                    <input type="text" name="room_number" value="{{ old('room_number', $doctor->doctorProfile?->room_number) }}"
                           class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Current Duty Status</label>
                    <select name="status" required
                            class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white focus:outline-none focus:border-teal-700">
                        <option value="available" @selected(($doctor->doctorProfile?->status) === 'available')>Available for Consults</option>
                        <option value="in_consultation" @selected(($doctor->doctorProfile?->status) === 'in_consultation')>In Consultation</option>
                        <option value="on_rounds" @selected(($doctor->doctorProfile?->status) === 'on_rounds')>On Hospital Rounds</option>
                        <option value="off_duty" @selected(($doctor->doctorProfile?->status) === 'off_duty')>Off Duty</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Clinical Biography</label>
                <textarea name="bio" rows="4"
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">{{ old('bio', $doctor->doctorProfile?->bio) }}</textarea>
            </div>

            <div class="pt-2 flex justify-end">
                <button type="submit"
                        class="px-4 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
                    Save Changes
                </button>
            </div>
        </form>
    </div>
@endsection
