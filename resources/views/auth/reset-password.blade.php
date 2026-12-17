<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose a new password — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-white text-slate-900 antialiased">
    <header class="h-[84px] px-4 sm:px-8 border-b border-slate-200/80 flex items-center justify-between">
        <a href="{{ route('login') }}" class="text-[28px] font-extrabold tracking-tight leading-none">BiLearn<span class="text-indigo-600">.</span></a>
        <p class="text-sm text-slate-500">
            Remembered it?
            <a href="{{ route('login') }}" class="ml-1 inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline">
                Log in <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </p>
    </header>

    <main class="px-4 sm:px-10 py-6 grid grid-cols-1 lg:grid-cols-[620px_1fr] gap-12 min-h-[calc(100vh-84px)]">
        <div class="hidden lg:block">
            <x-auth.showcase line1="A fresh start." line2="Same you." />
        </div>

        <section class="w-full max-w-[420px] mx-auto self-center">
            <h1 class="text-[28px] font-bold text-slate-900">Choose a new password.</h1>
            <p class="mt-2 text-sm text-slate-500">Enter and confirm your new password below.</p>

            @if($errors->any())
                <div class="mt-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}" class="mt-8 space-y-5">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-800 mb-2">University email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"
                           class="w-full h-12 border border-slate-200 rounded-xl px-4 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-800 mb-2">New password</label>
                    <x-auth.password-input name="password" placeholder="Create a strong password" autocomplete="new-password" />
                    <p class="mt-1.5 text-xs text-slate-500">Use at least 8 characters.</p>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-800 mb-2">Confirm new password</label>
                    <x-auth.password-input name="password_confirmation" placeholder="Repeat your new password" autocomplete="new-password" />
                </div>

                <button type="submit" class="w-full h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    Reset password <x-icon name="arrow-right" />
                </button>
            </form>
        </section>
    </main>
</body>
</html>
