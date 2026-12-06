<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">
    <header class="h-16 px-8 border-b border-slate-100 flex items-center justify-between">
        <span class="text-2xl font-extrabold tracking-tight">BiLearn<span class="text-indigo-600">.</span></span>
        <div class="text-xs text-slate-500">
            New to BiLearn? <a href="{{ route('register') }}" class="text-indigo-600 font-semibold hover:underline ml-1">Create an account ↗</a>
        </div>
    </header>

    <div class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[calc(100vh-4rem)]">
        <!-- Left Lavender Showcase Panel -->
        <div class="bg-[#EFEEFC] rounded-3xl p-10 flex flex-col justify-between min-h-[540px]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-indigo-600 mb-4">A little clarity. A lot of possibility.</p>
                <h1 class="text-4xl font-extrabold text-slate-900 leading-tight">Less searching.<br>More understanding.</h1>
                <p class="text-sm text-slate-600 mt-3 max-w-sm">Your courses, credits, and study tools—finally on the same page.</p>

                <!-- Preview Course Card -->
                <div class="bg-white rounded-2xl p-5 mt-8 shadow-sm">
                    <div class="flex justify-between text-xs mb-2">
                        <span class="text-slate-400 font-semibold">CS201</span>
                        <span class="text-indigo-600 font-bold">4 SKS</span>
                    </div>
                    <p class="font-bold text-slate-900">Data Structures</p>
                    <p class="text-xs text-slate-400 mt-1">6 of 10 modules complete</p>
                    <div class="w-full bg-slate-100 h-1.5 rounded-full mt-3">
                        <div class="bg-indigo-600 h-full rounded-full w-3/5"></div>
                    </div>
                </div>

                <!-- Lime Accent Card -->
                <div class="bg-[#D9F27E] rounded-2xl p-5 mt-4 flex items-center justify-between">
                    <div>
                        <p class="text-sm font-bold text-slate-900">Make your knowledge stick.</p>
                        <p class="text-xs text-slate-700 mt-0.5">24 flashcards. One focused session.</p>
                    </div>
                    <span class="text-slate-900 font-bold">↗</span>
                </div>
            </div>

            <p class="text-[11px] font-bold tracking-widest text-indigo-600 mt-8">READ → RECALL → REPEAT</p>
        </div>

        <!-- Right Login Form -->
        <div class="max-w-md w-full mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Good to see you again.</h2>
            <p class="text-sm text-slate-500 mt-1 mb-8">Log in and pick up where you left off.</p>

            @if(session('status'))
                <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @error('email')
                <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">University email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="you@university.ac.id"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="password" required placeholder="Enter your password"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-500">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600">
                        Keep me logged in
                    </label>
                    <a href="{{ route('password.request') }}" class="text-indigo-600 font-semibold hover:underline">Forgot password?</a>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-3.5 rounded-xl transition">
                    Log in →
                </button>
            </form>
        </div>
    </div>
</body>
</html>