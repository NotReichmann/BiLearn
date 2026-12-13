<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiLearn. — Student Learning Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#FAFAFB] text-slate-900 font-sans antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-slate-200/80 flex flex-col justify-between p-5 fixed h-full">
            <div>
                <a href="{{ route('library.index') }}" class="text-2xl font-extrabold tracking-tight text-slate-900 block mb-8">
                    BiLearn<span class="text-indigo-600">.</span>
                </a>

                <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3 px-3">Workspace</p>
                <nav class="space-y-1">
                    <a href="{{ route('library.index') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('library.*') || request()->routeIs('modules.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-icon name="book-open" class="w-[18px] h-[18px]"/> Learning library
                    </a>
                    <a href="{{ route('flashcards.create') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('flashcards.*') ? 'bg-indigo-50 text-indigo-600 font-semibold' : 'text-slate-600 hover:bg-slate-50' }}">
                        <x-icon name="layers" class="w-[18px] h-[18px]"/> My flashcards
                    </a>
                </nav>

                <!-- Your Studies Card -->
                <div class="mt-8 bg-slate-50 border border-slate-200/60 rounded-2xl p-4">
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">Your Studies</p>
                    <p class="text-sm font-semibold text-slate-800">{{ auth()->user()->major->name ?? 'Computer Science' }}</p>
                    <p class="text-xs text-slate-500 mt-1">Semester {{ auth()->user()->current_semester ?? 3 }}</p>
                </div>

                <!-- Motivational Card -->
                <div class="mt-4 bg-indigo-50/70 rounded-2xl p-4">
                    <p class="text-xs font-bold text-indigo-600">Small steps. Big ideas.</p>
                    <p class="text-xs text-slate-600 mt-1 leading-relaxed">A little learning every day goes a long way.</p>
                </div>
            </div>

            <div class="text-xs text-slate-400 px-2">
                © 2026 BiLearn
            </div>
        </aside>

        <!-- Main Content Area -->
        <div class="flex-1 ml-64 flex flex-col">
            <!-- Top Header -->
            <header class="h-16 bg-white border-b border-slate-200/80 px-8 flex items-center justify-between sticky top-0 z-10">
                <form action="{{ route('library.index') }}" method="GET" class="w-96 relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search courses, modules, or flashcards" 
                           class="w-full bg-slate-100/80 border-none rounded-xl pl-10 pr-12 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                    <x-icon name="search" class="absolute left-3.5 top-2.5 w-4 h-4 text-slate-400"/>
                    <kbd class="absolute right-3 top-2 text-[11px] text-slate-400 bg-white px-1.5 py-0.5 rounded border border-slate-200">⌘ K</kbd>
                </form>

                <div class="flex items-center gap-4">
                    <span class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs text-slate-500 hover:text-red-600">Log out</button>
                    </form>
                </div>
            </header>

            <main class="p-8 max-w-7xl w-full mx-auto">
                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>