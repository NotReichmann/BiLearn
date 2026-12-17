<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BiLearn. — Student Learning Library</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
@php
    $navUser = auth()->user();
    $navMajors = \App\Models\Major::orderBy('name')->get();
    $navSemester = $navUser->current_semester;
    $navItem = 'flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition';
    $navActive = 'bg-indigo-50 text-indigo-600 font-semibold';
    $navIdle = 'text-slate-600 hover:bg-slate-50';
    $navDisabled = 'text-slate-400 cursor-not-allowed';
@endphp
<body class="bg-[#F8F9FB] text-slate-900 font-sans antialiased" x-data="{ helpOpen: false, navOpen: false }" @keydown.escape.window="navOpen = false">
    {{-- Top bar --}}
    <header class="fixed inset-x-0 top-0 z-30 h-[84px] bg-white border-b border-slate-200/80 flex items-center">
        <div class="shrink-0 lg:w-56 pl-4 lg:pl-8 pr-3 flex items-center gap-3">
            <button type="button" @click="navOpen = !navOpen" class="lg:hidden text-slate-600 hover:text-slate-900" aria-label="Open menu" :aria-expanded="navOpen">
                <x-icon name="menu" class="w-6 h-6" />
            </button>
            <a href="{{ route('library.index') }}" class="text-[28px] font-extrabold tracking-tight text-slate-900 leading-none">
                BiLearn<span class="text-indigo-600">.</span>
            </a>
        </div>

        <form action="{{ route('library.index') }}" method="GET" role="search"
              x-data="{ mac: /Mac|iPhone|iPad/.test(navigator.platform) }"
              @keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); $refs.q.focus() }"
              class="relative hidden sm:block flex-1 max-w-[550px]">
            <x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-slate-400" />
            <input x-ref="q" type="text" name="search" value="{{ request('search') }}" placeholder="Search courses, modules, or flashcards"
                   class="w-full h-11 bg-slate-100 border border-slate-200 rounded-xl pl-11 pr-16 text-sm placeholder:text-slate-500 transition focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
            <span class="absolute right-4 top-1/2 -translate-y-1/2 text-[11px] text-slate-400 pointer-events-none" x-text="mac ? '⌘ K' : 'Ctrl K'">Ctrl K</span>
        </form>

        <div class="ml-auto pr-4 lg:pr-8 flex items-center gap-4 lg:gap-6">
            <div class="relative flex items-center" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" :aria-expanded="open" aria-haspopup="true"
                        class="flex items-center text-slate-500 hover:text-slate-800 transition" aria-label="Notifications">
                    <x-icon name="bell" class="w-5 h-5" />
                </button>
                <div x-show="open" x-cloak x-transition.origin.top.right
                     class="absolute right-0 top-full mt-3 w-72 max-w-[calc(100vw-2rem)] bg-white border border-slate-200/80 rounded-2xl shadow-lg p-5">
                    <p class="text-sm font-semibold text-slate-900">Notifications</p>
                    <p class="text-xs text-slate-500 mt-1">You are all caught up. New activity will show up here.</p>
                </div>
            </div>

            <div class="relative" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="open = false">
                <button type="button" @click="open = !open" aria-haspopup="menu" :aria-expanded="open"
                        class="flex items-center gap-2.5 text-sm font-medium text-slate-800 hover:text-indigo-600 transition">
                    <x-icon name="user" class="w-5 h-5" />
                    <span class="hidden sm:inline">My account</span>
                    <x-icon name="chevron-down" class="w-4 h-4 text-slate-500" />
                </button>

                <div x-show="open" x-cloak x-transition.origin.top.right role="menu"
                     class="absolute right-0 mt-3 w-60 bg-white border border-slate-200/80 rounded-2xl shadow-lg p-1.5">
                    <div class="px-3 py-2.5 border-b border-slate-100 mb-1">
                        <p class="text-sm font-semibold text-slate-900 truncate">{{ $navUser->name }}</p>
                        <p class="text-xs text-slate-500 truncate">{{ $navUser->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" role="menuitem" class="w-full text-left px-3 py-2 rounded-xl text-sm text-slate-700 hover:bg-slate-50 hover:text-red-600 transition">
                            Log out
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    {{-- Sidebar (slides in from the left below the lg breakpoint) --}}
    <div x-show="navOpen" x-cloak x-transition.opacity @click="navOpen = false"
         class="fixed inset-x-0 bottom-0 top-[84px] z-30 bg-slate-900/30 lg:hidden"></div>

    <aside :class="navOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed top-[84px] bottom-0 left-0 z-40 w-56 bg-white border-r border-slate-200/80 flex flex-col justify-between px-5 py-6 overflow-y-auto transition-transform duration-200 lg:translate-x-0">
        <div>
            <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-400 mb-3 px-1">Workspace</p>
            <nav class="space-y-1">
                <a href="{{ route('overview') }}" class="{{ $navItem }} {{ request()->routeIs('overview') ? $navActive : $navIdle }}">
                    <x-icon name="layout-grid" class="w-5 h-5" /> Overview
                </a>
                <a href="{{ route('library.index') }}" class="{{ $navItem }} {{ request()->routeIs('library.*', 'modules.*') ? $navActive : $navIdle }}">
                    <x-icon name="book-open" class="w-5 h-5" /> Learning library
                </a>
                <a href="{{ route('flashcards.create') }}" class="{{ $navItem }} {{ request()->routeIs('flashcards.*') ? $navActive : $navIdle }}">
                    <x-icon name="layers" class="w-5 h-5" /> My flashcards
                </a>
                <a href="{{ route('progress') }}" class="{{ $navItem }} {{ request()->routeIs('progress') ? $navActive : $navIdle }}">
                    <x-icon name="check" class="w-5 h-5" /> My progress
                </a>
            </nav>

            {{-- Your studies: saves major and semester to the user --}}
            <form method="POST" action="{{ route('library.preferences') }}" class="mt-6 bg-slate-50 border border-slate-200/60 rounded-2xl p-4">
                @csrf
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Your Studies</p>

                <label class="relative block">
                    <span class="sr-only">Major</span>
                    <select name="major_id" onchange="this.form.submit()"
                            class="w-full appearance-none bg-transparent border-none p-0 pr-5 text-sm font-semibold text-slate-800 focus:ring-0 focus:outline-none focus-visible:text-indigo-600 cursor-pointer">
                        @if(! $navUser->major_id)
                            <option value="" disabled selected>Select your major</option>
                        @endif
                        @foreach($navMajors as $navMajor)
                            <option value="{{ $navMajor->id }}" @selected($navUser->major_id == $navMajor->id)>{{ $navMajor->name }}</option>
                        @endforeach
                    </select>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 absolute right-0 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
                </label>

                <label class="relative block mt-2.5">
                    <span class="sr-only">Semester</span>
                    <select name="semester" onchange="this.form.submit()"
                            class="w-full appearance-none bg-transparent border-none p-0 pr-5 text-sm font-semibold text-slate-800 focus:ring-0 focus:outline-none focus-visible:text-indigo-600 cursor-pointer">
                        @if(! $navSemester)
                            <option value="" disabled selected>Select your semester</option>
                        @endif
                        @for($sem = 1; $sem <= 8; $sem++)
                            <option value="{{ $sem }}" @selected($navSemester == $sem)>Semester {{ $sem }}</option>
                        @endfor
                    </select>
                    <x-icon name="chevron-down" class="w-3.5 h-3.5 absolute right-0 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
                </label>
            </form>

            <div class="mt-4 bg-[#EFEEFC] rounded-2xl p-4">
                <p class="text-xs font-bold text-indigo-600">Small steps. Big ideas.</p>
                <p class="text-xs text-slate-500 mt-1 leading-relaxed">A little learning every day goes a long way.</p>
            </div>
        </div>

        <div class="space-y-3 px-1 pt-6">
            <button type="button" @click="helpOpen = true" class="flex items-center gap-3 text-sm text-slate-600 hover:text-indigo-600 transition">
                <x-icon name="circle-help" class="w-5 h-5" /> Help &amp; support
            </button>
            <p class="text-xs text-slate-400">© 2026 BiLearn</p>
        </div>
    </aside>

    {{-- Page content --}}
    <div class="pt-[84px] lg:pl-56">
        <main class="px-4 sm:px-10 py-8 max-w-[1400px] w-full mx-auto">
            @if(session('status'))
                <div class="mb-6 rounded-xl bg-emerald-50 px-4 py-3 text-sm text-emerald-700">{{ session('status') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 px-4 py-3 text-sm text-red-700">{{ $errors->first() }}</div>
            @endif

            @yield('content')
        </main>
    </div>

    {{-- Help & support --}}
    <div x-show="helpOpen" x-cloak x-transition.opacity @keydown.escape.window="helpOpen = false" @click.self="helpOpen = false"
         class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 p-4" role="dialog" aria-modal="true" aria-labelledby="help-title">
        <div class="w-full max-w-lg bg-white rounded-3xl p-7 shadow-xl">
            <div class="flex items-start justify-between">
                <h2 id="help-title" class="text-xl font-bold text-slate-900">Help &amp; support</h2>
                <button type="button" @click="helpOpen = false" class="text-slate-400 hover:text-slate-700" aria-label="Close help">
                    <x-icon name="x" class="w-5 h-5" />
                </button>
            </div>
            <dl class="mt-5 space-y-4 text-sm">
                <div>
                    <dt class="font-semibold text-slate-900">Learning library</dt>
                    <dd class="text-slate-500 mt-0.5">Open a course, read each module, and use the completion button to track your progress.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-slate-900">Flashcards</dt>
                    <dd class="text-slate-500 mt-0.5">Pick sections from any course, name your set, and choose how many cards to study.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-slate-900">Study shortcuts</dt>
                    <dd class="text-slate-500 mt-0.5">Space flips a card. 1 marks Study again, 2 marks Got it.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-slate-900">Search</dt>
                    <dd class="text-slate-500 mt-0.5">Press Ctrl K (or ⌘ K on Mac) to jump to the search box from any page.</dd>
                </div>
                <div>
                    <dt class="font-semibold text-slate-900">Your studies</dt>
                    <dd class="text-slate-500 mt-0.5">Change your major and semester in the sidebar to update what the library shows.</dd>
                </div>
            </dl>
        </div>
    </div>
</body>
</html>
