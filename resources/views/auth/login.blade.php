<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-slate-900 antialiased">
    <header class="h-[84px] px-8 border-b border-slate-200/80 flex items-center justify-between">
        <a href="{{ route('login') }}" class="text-[28px] font-extrabold tracking-tight leading-none">BiLearn<span class="text-indigo-600">.</span></a>
        <p class="text-sm text-slate-500">
            New to BiLearn?
            <a href="{{ route('register') }}" class="ml-1 inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline">
                Create an account <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </p>
    </header>

    <main class="px-4 sm:px-10 py-6 grid grid-cols-1 lg:grid-cols-[620px_1fr] gap-12 min-h-[calc(100vh-84px)]">
        <x-auth.showcase line1="Less searching." line2="More understanding." />

        <section class="w-full max-w-[420px] mx-auto self-center">
            <h2 class="text-[28px] font-bold text-slate-900">Good to see you again.</h2>
            <p class="mt-2 text-sm text-slate-500">Log in and pick up where you left off.</p>

            @if(session('status'))
                <div class="mt-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @error('email')
                <div class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
            @enderror

            <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-slate-800 mb-2">University email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           placeholder="you@university.ac.id"
                           class="w-full h-12 border border-slate-200 rounded-xl px-4 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-800 mb-2">Password</label>
                    <x-auth.password-input name="password" placeholder="Enter your password" autocomplete="current-password" />
                </div>

                <div class="flex items-center justify-between text-xs">
                    <label class="flex items-center gap-2 text-slate-500">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Keep me logged in
                    </label>
                    <a href="{{ route('password.request') }}" class="font-medium text-indigo-600 hover:underline">Forgot password?</a>
                </div>

                <button type="submit" class="w-full h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    Log in <x-icon name="arrow-right" />
                </button>
            </form>

            <div class="my-6 flex items-center gap-4 text-xs text-slate-400">
                <span class="h-px flex-1 bg-slate-200"></span>or<span class="h-px flex-1 bg-slate-200"></span>
            </div>

            <button type="button" disabled title="Coming soon"
                    class="w-full h-12 rounded-xl border border-slate-200 bg-white text-sm font-medium text-slate-800 disabled:cursor-not-allowed disabled:opacity-60">
                Continue with university SSO
            </button>

            <p class="mt-6 text-center text-xs text-slate-500">
                New here?
                <a href="{{ route('register') }}" class="font-semibold text-indigo-600 hover:underline">Create an account</a>
            </p>
        </section>
    </main>
</body>
</html>
