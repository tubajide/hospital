@extends('layouts.app')

@section('title', 'Care Team & Doctors')
@section('page_title', 'Care Team & Physicians')
@section('page_subtitle', 'Browse Maryam Abacha Hospital specialists and schedule an appointment via slide-over.')

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-3.5 mb-5 flex flex-wrap items-center gap-1.5">
        <a href="{{ route('patient.doctors', ['department' => 'all']) }}"
           class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $department === 'all' ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
            All Departments
        </a>
        @foreach($departments as $dept)
            <a href="{{ route('patient.doctors', ['department' => $dept]) }}"
               class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $department === $dept ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                {{ $dept }}
            </a>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($doctors as $doc)
            @php $prof = $doc->doctorProfile; @endphp
            <div class="bg-white border border-stone-200/90 rounded-lg p-5 flex flex-col justify-between gap-4">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-md bg-[#142321] text-teal-200 flex items-center justify-center text-sm font-semibold shrink-0">
                                {{ $doc->initials() }}
                            </div>
                            <div>
                                <h3 class="text-base font-semibold text-zinc-900">{{ $doc->name }}</h3>
                                <div class="text-xs font-medium text-teal-800">{{ $prof?->specialty }}</div>
                                <div class="text-[11px] text-stone-500">{{ $prof?->department }} · {{ $prof?->room_number }}</div>
                            </div>
                        </div>
                        <x-status-badge :status="$prof?->status ?? 'available'" />
                    </div>

                    @if($prof?->bio)
                        <p class="mt-3.5 text-xs text-stone-600 leading-relaxed">{{ $prof->bio }}</p>
                    @endif
                </div>

                <div class="pt-3.5 border-t border-stone-100 flex items-center justify-between gap-3">
                    <div class="tabular-nums-mono text-xs text-stone-500">
                        <span>{{ $prof?->years_experience }} yrs exp</span>
                        <span class="mx-1.5">·</span>
                        <span class="text-zinc-800 font-semibold">&#8358;{{ number_format((float) ($prof?->consultation_fee ?? 4000), 0) }}</span>
                    </div>
                    <button type="button"
                            data-open-popout="popout-book-appointment"
                            data-preselect-field="doctor_id"
                            data-preselect-value="{{ $doc->id }}"
                            class="px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold transition-colors cursor-pointer">
                        <i class="fa-regular fa-calendar-plus mr-1 text-[11px]"></i> Book Visit
                    </button>
                </div>
            </div>
        @endforeach
    </div>
@endsection

@push('popouts')
    @include('patient.partials.book-popout')
@endpush
