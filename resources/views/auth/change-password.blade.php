<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password — Maryam Abacha Women &amp; Children Hospital, Sokoto</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Newsreader:ital,opsz,wght@0,6..72,400;0,6..72,500;1,6..72,400&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('vendor/fontawesome/css/all.min.css') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        .font-editorial { font-family: 'Newsreader', Georgia, Cambria, serif; }
    </style>
</head>
<body class="min-h-screen bg-[#F5F4F0] text-zinc-900 flex flex-col selection:bg-[#0F1D1B] selection:text-[#E5C278]">
    <div class="flex-1 flex flex-col justify-between px-5 py-7 sm:px-10">
        <div class="flex items-center justify-between gap-4 max-w-5xl w-full mx-auto">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-lg bg-[#0F1D1B] border border-[#D4A853]/40 text-[#E5C278] flex items-center justify-center shrink-0">
                    <i class="fa-solid fa-staff-snake text-sm"></i>
                </div>
                <div class="leading-tight">
                    <div class="text-sm font-semibold text-zinc-900">Maryam Abacha Hospital</div>
                    <div class="text-[10px] uppercase tracking-[0.13em] text-stone-500">Sokoto · Clinical Portal</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-xs font-medium text-stone-500 hover:text-zinc-900 inline-flex items-center gap-1.5 cursor-pointer">
                    <i class="fa-solid fa-arrow-right-from-bracket text-[10px]"></i> Sign out
                </button>
            </form>
        </div>

        <div class="w-full max-w-[440px] mx-auto my-8">
            <div class="mb-6">
                <div class="tabular-nums-mono text-[11px] font-semibold uppercase tracking-[0.16em] text-teal-800">
                    Account Security
                </div>
                <h1 class="font-editorial text-3xl sm:text-[34px] font-medium text-zinc-900 tracking-tight mt-1">
                    {{ $forced ? 'Set a new password' : 'Change your password' }}
                </h1>
                <p class="text-xs sm:text-sm text-stone-500 mt-1">
                    @if($forced)
                        Welcome, {{ auth()->user()->name }}. This is your first sign-in, so you need to replace the password you were given before you can use the portal.
                    @else
                        Enter your current password, then choose a new one.
                    @endif
                </p>
            </div>

            @if($errors->any())
                <div class="mb-5 px-4 py-3 rounded-lg bg-rose-50 border border-rose-200 text-rose-900 text-xs sm:text-sm flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-700 mt-0.5"></i>
                    <div>{{ $errors->first() }}</div>
                </div>
            @endif

            <div class="bg-white border border-stone-200/90 rounded-xl p-6 sm:p-7 shadow-sm">
                <form method="POST" action="{{ route('password.change.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    @foreach([
                        ['current_password', 'Current Password', 'current-password', 'The password you just signed in with'],
                        ['password', 'New Password', 'new-password', 'At least 8 characters, letters and numbers'],
                        ['password_confirmation', 'Confirm New Password', 'new-password', 'Re-enter your new password'],
                    ] as [$field, $label, $autocomplete, $placeholder])
                        <div>
                            <label for="{{ $field }}" class="block text-xs font-semibold text-stone-700 mb-1.5">{{ $label }}</label>
                            <div class="relative">
                                <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-stone-400">
                                    <i class="fa-solid fa-lock text-xs"></i>
                                </span>
                                <input id="{{ $field }}"
                                       name="{{ $field }}"
                                       type="password"
                                       required
                                       autocomplete="{{ $autocomplete }}"
                                       placeholder="{{ $placeholder }}"
                                       class="w-full pl-9 pr-3 py-2.5 text-sm bg-[#FAF9F6] focus:bg-white border border-stone-300 rounded-lg text-zinc-900 placeholder:text-stone-400 focus:outline-none focus:border-teal-800 focus:ring-2 focus:ring-teal-800/15 transition-colors">
                            </div>
                        </div>
                    @endforeach

                    <button type="submit"
                            class="w-full py-3 px-4 rounded-lg bg-[#0F1D1B] hover:bg-[#19302C] text-white text-sm font-semibold transition-colors flex items-center justify-center gap-2 shadow-xs cursor-pointer">
                        <span>Update Password</span>
                        <i class="fa-solid fa-arrow-right text-xs text-[#E5C278]"></i>
                    </button>
                </form>
            </div>
        </div>

        <div class="text-center text-[11px] text-stone-400">
            &copy; {{ now()->year }} Maryam Abacha Women &amp; Children Hospital, Sokoto · Sokoto State Ministry of Health
        </div>
    </div>
</body>
</html>
