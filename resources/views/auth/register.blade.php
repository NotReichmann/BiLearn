<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-slate-900 antialiased">
    <header class="h-16 px-8 border-b border-slate-100 flex items-center justify-between">
        <a href="{{ route('register') }}" class="text-2xl font-extrabold tracking-tight">
            BiLearn<span class="text-indigo-600">.</span>
        </a>
        <div class="text-xs text-slate-500">
            Already registered?
            <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline ml-1">Log in ↗</a>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-10 grid grid-cols-1 lg:grid-cols-2 gap-12 items-center min-h-[calc(100vh-4rem)]">
        <section class="bg-[#EFEEFC] rounded-3xl p-10 flex flex-col justify-between min-h-[540px]">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-widest text-indigo-600 mb-4">A little clarity. A lot of possibility.</p>
                <h1 class="text-4xl font-extrabold text-slate-900 leading-tight">Start learning<br>with more clarity.</h1>
                <p class="text-sm text-slate-600 mt-3 max-w-sm">Create your BiLearn account to keep your courses and study sessions together.</p>
                <div class="bg-white rounded-2xl p-5 mt-8 shadow-sm">
                    <p class="font-bold text-slate-900">Your learning library</p>
                    <p class="text-xs text-slate-500 mt-1">Courses, modules, and flashcards in one place.</p>
                </div>
            </div>
            <p class="text-[11px] font-bold tracking-widest text-indigo-600 mt-8">READ → RECALL → REPEAT</p>
        </section>

        <section class="max-w-md w-full mx-auto">
            <h2 class="text-3xl font-extrabold text-slate-900">Create your account.</h2>
            <p class="text-sm text-slate-500 mt-1 mb-8">Already have an account? <a href="{{ route('login') }}" class="text-indigo-600 font-semibold hover:underline">Log in</a>.</p>

            <form method="POST" action="{{ route('register.store') }}" class="space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-xs font-semibold text-slate-700 mb-1.5">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                    @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@university.ac.id"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                    @error('email')
                        <p class="mt-1 text-xs text-red-600">{{ $message }} @if(str_contains($message, 'already uses this email')) <a href="{{ route('login') }}" class="font-semibold underline">Log in</a>@endif</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                    @error('password') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-semibold text-slate-700 mb-1.5">Confirm password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-indigo-500">
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold py-3.5 rounded-xl transition">
                    Create account →
                </button>
            </form>
        </section>
    </main>
</body>
</html>
