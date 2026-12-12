@extends('layouts.app')

@section('title', 'User Accounts')
@section('page_title', 'System User Accounts')
@section('page_subtitle', 'Manage administrator, physician, and patient login accounts.')

@section('header_actions')
    <button type="button" data-open-popout="popout-add-admin"
            class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-md bg-[#142321] hover:bg-[#1c322f] text-white text-xs font-semibold cursor-pointer">
        <i class="fa-solid fa-user-shield text-[11px]"></i>
        <span>Add Administrator</span>
    </button>
@endsection

@section('content')
    <div class="bg-white border border-stone-200/90 rounded-lg p-4 mb-5 flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-1.5">
            @foreach(['all' => 'All Roles', 'admin' => 'Administrators', 'doctor' => 'Physicians', 'patient' => 'Patients'] as $key => $label)
                <a href="{{ route('admin.users', ['role' => $key, 'q' => $search]) }}"
                   class="px-3 py-1.5 rounded-md text-xs font-medium {{ $role === $key ? 'bg-[#142321] text-white' : 'bg-stone-100 text-stone-600 hover:bg-stone-200/70' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <form method="GET" action="{{ route('admin.users') }}" class="flex items-center gap-2">
            <input type="hidden" name="role" value="{{ $role }}">
            <div class="relative flex-1 sm:w-64">
                <i class="fa-solid fa-magnifying-glass text-stone-400 text-xs absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="text" name="q" value="{{ $search }}" placeholder="Search name or email..."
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
                        <th class="py-3 px-4">User</th>
                        <th class="py-3 px-4">Role</th>
                        <th class="py-3 px-4">Identifier</th>
                        <th class="py-3 px-4">Phone</th>
                        <th class="py-3 px-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200/80 text-sm">
                    @foreach($users as $u)
                        @php
                            $roleBadge = match($u->role) {
                                'admin' => 'bg-zinc-900 text-white border-zinc-900',
                                'doctor' => 'bg-teal-50 text-teal-800 border-teal-200',
                                default => 'bg-stone-100 text-stone-700 border-stone-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#FAF9F6]">
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <div class="font-semibold text-zinc-900">{{ $u->name }}</div>
                                <div class="text-xs text-stone-500">{{ $u->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-[11px] font-semibold border capitalize {{ $roleBadge }}">
                                    {{ $u->role }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap tabular-nums-mono text-xs text-stone-600">
                                @if($u->isDoctor())
                                    {{ $u->doctorProfile?->license_number ?? '—' }}
                                @elseif($u->isPatient())
                                    {{ $u->patientProfile?->mrn ?? '—' }}
                                @else
                                    SYS-ADMIN
                                @endif
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap text-xs text-stone-600">{{ $u->phone ?? '—' }}</td>
                            <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                @if($u->id === Auth::id())
                                    <span class="text-xs text-stone-400">Current Session</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                          onsubmit="return confirm('Remove account for {{ addslashes($u->name) }}?');" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-800 text-xs font-medium cursor-pointer">
                                            <i class="fa-regular fa-trash-can text-[10px] mr-1"></i> Remove
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('popouts')
    <x-slide-popout id="popout-add-admin"
                    title="Create Administrator Account"
                    subtitle="Grant hospital administration privileges for MAWCH Sokoto."
                    badge="Admin Access">
        <form id="form-add-admin" method="POST" action="{{ route('admin.users.store-admin') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Full Name</label>
                <input type="text" name="name" required placeholder="e.g. Mal. Abubakar Sani"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Official Email</label>
                <input type="email" name="email" required placeholder="admin.name@mawch-sokoto.org"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Phone Number</label>
                <input type="text" name="phone" placeholder="+234 803 ..."
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
            <div>
                <label class="block text-xs font-medium text-stone-700 mb-1">Password</label>
                <input type="password" name="password" required placeholder="Min. 8 characters"
                       class="w-full px-3 py-2 text-sm border border-stone-300 rounded-md focus:outline-none focus:border-teal-700">
            </div>
        </form>

        <x-slot:footer>
            <button type="button" data-close-popout="popout-add-admin"
                    class="px-3.5 py-2 rounded-md border border-stone-300 bg-white text-xs font-medium text-stone-700 cursor-pointer">
                Cancel
            </button>
            <button type="submit" form="form-add-admin"
                    class="px-4 py-2 rounded-md bg-[#142321] text-white text-xs font-semibold cursor-pointer">
                Create Administrator
            </button>
        </x-slot:footer>
    </x-slide-popout>
@endpush
