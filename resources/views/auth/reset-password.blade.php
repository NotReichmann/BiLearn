<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose a new password — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">
    <main class="max-w-md mx-auto px-6 py-16">
        <a href="{{ route('login') }}" class="text-2xl font-extrabold tracking-tight">BiLearn<span class="text-indigo-600">.</span></a>
        <h1 class="text-3xl font-extrabold mt-10">Choose a new password.</h1>
        <p class="text-sm text-slate-500 mt-2 mb-8">Enter and confirm your new password below.</p>

        @if($errors->any())
            <div class="mb-5 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $email) }}" required autocomplete="email"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
            </div>
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">New password</label>
                <input id="password" type="password" name="password" required autocomplete="new-password"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
            </div>
            <div>
                <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm new password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
            </div>
            <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-3.5 rounded-xl transition">
                Reset password
            </button>
        </form>
    </main>
</body>
</html>
