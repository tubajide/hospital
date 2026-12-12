@extends('layouts.app')

@section('title', 'Hospital Announcements')
@section('page_title', 'Hospital Announcements & Public Notices')
@section('page_subtitle', 'Publish immunization drives, clinic hour updates, and staff circulars.')

@section('header_actions')
    <button type="button" data-open-popout="popout-new-announcement"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-bullhorn text-[11px] text-[#E5C278]"></i>
        <span>Publish Notice</span>
    </button>
@endsection

@section('content')
    <div class="space-y-3.5">
        @forelse($announcements as $ann)
            <div class="bg-white border border-stone-200/90 rounded-xl p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                <div class="space-y-1.5">
                    <div class="flex items-center gap-2 flex-wrap">
                        <x-status-badge :status="$ann->category" />
                        <span class="px-2 py-0.5 rounded bg-stone-100 text-stone-600 text-[11px] font-medium capitalize">Audience: {{ $ann->audience }}</span>
                        <span class="tabular-nums-mono text-[11px] text-stone-400">{{ $ann->published_at->format('M j, Y') }}</span>
                        @if(! $ann->is_active)
                            <span class="px-2 py-0.5 rounded bg-stone-200 text-stone-600 text-[10px] font-semibold">Hidden</span>
                        @endif
                    </div>
                    <h3 class="text-base font-semibold text-zinc-900">{{ $ann->title }}</h3>
                    <p class="text-xs text-stone-600 leading-relaxed">{{ $ann->body }}</p>
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <form method="POST" action="{{ route('admin.announcements.toggle', $ann) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="px-3 py-1.5 rounded-md border border-stone-300 bg-white hover:bg-stone-50 text-xs font-medium text-zinc-700 cursor-pointer">
                            {{ $ann->is_active ? 'Hide' : 'Publish' }}
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.announcements.destroy', $ann) }}" onsubmit="return confirm('Delete this announcement?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-2.5 py-1.5 rounded-md border border-rose-200 bg-rose-50 text-rose-800 text-xs font-medium cursor-pointer">
                            <i class="fa-regular fa-trash-can"></i>
                        </button>
                    </form>
                </div>
            </div>
        @empty
            <div class="bg-white border border-stone-200/90 rounded-xl p-10 text-center text-sm text-stone-500">
                No announcements published yet.
            </div>
        @endforelse
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-new-announcement" title="Publish Hospital Announcement" subtitle="Public notices appear automatically on the hospital landing page." badge="Broadcast">
        <form id="form-new-ann" method="POST" action="{{ route('admin.announcements.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Headline</label>
                <input type="text" name="title" required placeholder="e.g. Free Polio & Measles Vaccination Week"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Category</label>
                    <select name="category" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="general">General Notice</option>
                        <option value="immunization">Immunization Drive</option>
                        <option value="clinic_hours">Clinic Hours</option>
                        <option value="emergency">Emergency Advisory</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-stone-700 mb-1">Audience</label>
                    <select name="audience" required class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md bg-white">
                        <option value="public">Public (Landing Page)</option>
                        <option value="all">All Portals &amp; Public</option>
                        <option value="doctors">Doctors Only</option>
                        <option value="patients">Patients Only</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Announcement Details</label>
                <textarea name="body" rows="4" required placeholder="Provide dates, clinic room, or instructions..."
                          class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md"></textarea>
            </div>
        </form>
        <x-slot:footer>
            <button type="button" data-close-popout="popout-new-announcement" class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">Cancel</button>
            <button type="submit" form="form-new-ann" class="px-4 py-2 rounded-md bg-[#0F1D1B] text-white text-xs font-semibold cursor-pointer">Publish Notice</button>
        </x-slot:footer>
    </x-slide-popout>
@endpush
