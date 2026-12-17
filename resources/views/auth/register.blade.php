<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create an account — BiLearn.</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
@php
    $majors = \App\Models\Major::orderBy('name')->get();
    $input = 'w-full h-12 border border-slate-200 rounded-xl px-4 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500';
@endphp
<body class="bg-white text-slate-900 antialiased">
    <header class="h-[84px] px-8 border-b border-slate-200/80 flex items-center justify-between">
        <a href="{{ route('login') }}" class="text-[28px] font-extrabold tracking-tight leading-none">BiLearn<span class="text-indigo-600">.</span></a>
        <p class="text-sm text-slate-500">
            Already have an account?
            <a href="{{ route('login') }}" class="ml-1 inline-flex items-center gap-1 font-semibold text-indigo-600 hover:underline">
                Log in <x-icon name="arrow-up-right" class="w-3.5 h-3.5" />
            </a>
        </p>
    </header>

    <main class="px-4 sm:px-10 py-6 grid grid-cols-1 lg:grid-cols-[620px_1fr] gap-12 min-h-[calc(100vh-84px)]">
        <x-auth.showcase line1="One place." line2="Every possibility." />

        <section class="w-full max-w-[420px] mx-auto self-center">
            <h2 class="text-[28px] font-bold text-slate-900">Your next chapter starts here.</h2>
            <p class="mt-2 text-sm text-slate-500">Set up your studies. Make room for the big ideas.</p>

            <form method="POST" action="{{ route('register.store') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-slate-800 mb-2">Full name</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           placeholder="Your full name" class="{{ $input }}">
                    @error('name') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-800 mb-2">University email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           placeholder="you@university.ac.id" class="{{ $input }}">
                    @error('email')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }} @if(str_contains($message, 'already uses this email')) <a href="{{ route('login') }}" class="font-semibold underline">Log in</a>@endif</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-800 mb-2">Password</label>
                    <x-auth.password-input name="password" placeholder="Create a strong password" autocomplete="new-password" />
                    <p class="mt-1.5 text-xs text-slate-500">Use at least 8 characters.</p>
                    @error('password') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-800 mb-2">Confirm password</label>
                    <x-auth.password-input name="password_confirmation" placeholder="Repeat your password" autocomplete="new-password" />
                </div>

                <div class="grid grid-cols-[1fr_140px] gap-4">
                    <div>
                        <label for="major_id" class="block text-sm font-medium text-slate-800 mb-2">Major</label>
                        <div class="relative">
                            <select id="major_id" name="major_id" class="{{ $input }} appearance-none pr-10">
                                @foreach($majors as $major)
                                    <option value="{{ $major->id }}" @selected(old('major_id') == $major->id)>{{ $major->name }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
                        </div>
                    </div>
                    <div>
                        <label for="semester" class="block text-sm font-medium text-slate-800 mb-2">Semester</label>
                        <div class="relative">
                            <select id="semester" name="semester" class="{{ $input }} appearance-none pr-10">
                                @for($sem = 1; $sem <= 8; $sem++)
                                    <option value="{{ $sem }}" @selected((int) old('semester', 3) === $sem)>Semester {{ $sem }}</option>
                                @endfor
                            </select>
                            <x-icon name="chevron-down" class="w-4 h-4 absolute right-4 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
                        </div>
                    </div>
                </div>

                <label class="flex items-center gap-2.5 text-xs text-slate-500">
                    <input type="checkbox" name="terms" required class="rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    I agree to the Terms of Service and Privacy Policy.
                </label>

                <button type="submit" class="w-full h-12 inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold transition">
                    Create my account <x-icon name="arrow-right" />
                </button>
            </form>

            <p class="mt-6 text-center text-xs text-slate-500">
                Already have an account?
                <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:underline">Log in</a>
            </p>
        </section>
    </main>
</body>
</html>
