@extends('layouts.bilearn')

@section('content')
@php
    // "Continue learning": next unfinished module, preferring a course the user already started
    $completedIds = auth()->user()->modules()->wherePivot('is_completed', true)->pluck('modules.id')->all();
    $continue = null;
    foreach ($courses as $c) {
        $next = $c->modules->first(fn ($m) => ! in_array($m->id, $completedIds));
        if (! $next) { continue; }
        $started = $c->modules->contains(fn ($m) => in_array($m->id, $completedIds));
        if (! $continue || ($started && ! $continue['started'])) {
            $continue = ['course' => $c, 'module' => $next, 'started' => $started];
        }
    }
@endphp
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Your next big idea starts here.</h1>
        <p class="text-sm text-slate-500 mt-1">All your courses. A little less chaos. A lot more clarity.</p>
    </div>
    <div class="flex items-center gap-3">
    <a href="{{ route('courses.create', ['major_id' => $selectedMajor, 'semester' => $selectedSemester]) }}" class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 text-sm font-semibold px-4 py-2.5 rounded-xl transition">
        <x-icon name="plus" class="w-4 h-4"/> Add course
    </a>
    <a href="{{ route('flashcards.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
        <x-icon name="plus" class="w-4 h-4"/> Create flashcards
    </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    <div class="lg:col-span-2 bg-indigo-600 rounded-3xl p-7 text-white flex items-center justify-between shadow-sm">
        <div>
            <span class="text-[11px] font-bold uppercase tracking-widest text-indigo-200">Pick up where you left off</span>
            <h2 class="text-2xl font-bold mt-2">A little progress, every day.</h2>
            @if($continue)
                <p class="text-sm text-indigo-100 mt-1">{{ $continue['course']->title }} / {{ str_pad($continue['module']->order_number, 2, '0', STR_PAD_LEFT) }} · {{ $continue['module']->title }}</p>
                <div class="mt-5 flex items-center gap-4">
                    <a href="{{ route('modules.show', [$continue['course'], $continue['module']]) }}" class="inline-flex items-center gap-1.5 bg-white text-indigo-600 text-sm font-semibold px-4 py-2 rounded-xl hover:bg-indigo-50 transition">
                        Continue learning <x-icon name="arrow-right" />
                    </a>
                    <span class="text-xs text-indigo-200">{{ $continue['course']->completionPercentage(auth()->id()) }}% complete</span>
                </div>
            @else
                <p class="text-sm text-indigo-100 mt-1">No unfinished modules for this semester yet.</p>
            @endif
        </div>
        <div class="w-20 h-20 bg-indigo-500/50 rounded-2xl flex items-center justify-center text-3xl font-extrabold">
            {{ $continue ? str_pad($continue['module']->order_number, 2, '0', STR_PAD_LEFT) : '--' }}
        </div>
    </div>

    <div class="bg-white border border-slate-200/80 rounded-3xl p-7 flex flex-col justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Your Semester, at a glance</p>
            <div class="mt-3 flex items-baseline gap-1.5">
                <span class="text-4xl font-extrabold text-slate-900">{{ $totalSks }}</span>
                <span class="text-base font-medium text-slate-400">/ {{ $maxSks }} SKS</span>
            </div>
        </div>
        <div>
            <div class="w-full bg-slate-100 h-2 rounded-full overflow-hidden mt-4">
                <div class="bg-indigo-600 h-full rounded-full" style="width: {{ min(100, ($totalSks / $maxSks) * 100) }}%"></div>
            </div>
            <p class="text-xs text-slate-500 mt-3">{{ $courses->count() }} courses enrolled · {{ max(0, $maxSks - $totalSks) }} credits available</p>
        </div>
    </div>
</div>

@php
    // accent_color on a course picks one of these (full class names so Tailwind keeps them)
    $accents = [
        'indigo' => ['bg' => 'bg-indigo-50',  'text' => 'text-indigo-600',  'bar' => 'bg-indigo-600'],
        'blue'   => ['bg' => 'bg-blue-50',    'text' => 'text-blue-600',    'bar' => 'bg-blue-600'],
        'orange' => ['bg' => 'bg-orange-50',  'text' => 'text-orange-600',  'bar' => 'bg-orange-600'],
        'green'  => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-600', 'bar' => 'bg-emerald-600'],
        'purple' => ['bg' => 'bg-purple-50',  'text' => 'text-purple-600',  'bar' => 'bg-purple-600'],
        'amber'  => ['bg' => 'bg-amber-50',   'text' => 'text-amber-700',   'bar' => 'bg-amber-600'],
    ];
    $selectClass = 'h-11 appearance-none bg-white border border-slate-200 rounded-xl pl-4 pr-10 text-sm font-medium text-slate-700 focus:border-indigo-500 focus:ring-indigo-500';
@endphp

<div class="flex items-center gap-3 mb-4">
    <h3 class="text-xl font-bold text-slate-900">Your learning library</h3>
    <span class="text-xs text-slate-400">{{ $courses->count() }} {{ \Illuminate\Support\Str::plural('course', $courses->count()) }}</span>
</div>

<form method="GET" action="{{ route('library.index') }}" class="flex flex-wrap items-center gap-3 mb-6">
    <div class="relative flex-1 min-w-[220px]">
        <x-icon name="search" class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
        <input type="text" name="search" value="{{ $search }}" placeholder="Search your courses" aria-label="Search your courses"
               class="w-full h-11 bg-white border border-slate-200 rounded-xl pl-11 pr-4 text-sm placeholder:text-slate-400 focus:border-indigo-500 focus:ring-indigo-500">
    </div>

    <div class="relative">
        <select name="major_id" onchange="this.form.submit()" aria-label="Major" class="{{ $selectClass }}">
            @foreach($majors as $major)
                <option value="{{ $major->id }}" @selected($selectedMajor == $major->id)>{{ $major->name }}</option>
            @endforeach
        </select>
        <x-icon name="chevron-down" class="w-4 h-4 absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
    </div>

    <div class="relative">
        <select name="semester" onchange="this.form.submit()" aria-label="Semester" class="{{ $selectClass }}">
            @for($sem = 1; $sem <= 8; $sem++)
                <option value="{{ $sem }}" @selected($selectedSemester == $sem)>Semester {{ $sem }}</option>
            @endfor
        </select>
        <x-icon name="chevron-down" class="w-4 h-4 absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none" />
    </div>
</form>

@if($courses->isEmpty())
    <div class="bg-white border border-dashed border-slate-300 rounded-2xl px-6 py-14 text-center">
        <p class="text-sm font-semibold text-slate-800">No courses found</p>
        @if($search)
            <p class="text-xs text-slate-500 mt-1">Nothing matches "{{ $search }}" in this major and semester.</p>
            <a href="{{ route('library.index', ['major_id' => $selectedMajor, 'semester' => $selectedSemester]) }}" class="mt-4 inline-flex text-xs font-semibold text-indigo-600 hover:underline">Clear search</a>
        @else
            <p class="text-xs text-slate-500 mt-1">There are no courses for this major and semester yet. Try another semester, or
                <a href="{{ route('courses.create', ['major_id' => $selectedMajor, 'semester' => $selectedSemester]) }}" class="text-indigo-600 font-semibold hover:underline">add a course</a>.</p>
        @endif
    </div>
@else
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($courses as $course)
        @php
            $progress = $course->completionPercentage(auth()->id());
            $a = $accents[$course->accent_color] ?? $accents['indigo'];
            $done = (int) round($course->modules->count() * $progress / 100);
        @endphp
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-5">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg {{ $a['bg'] }} {{ $a['text'] }} font-semibold text-sm flex items-center justify-center">{{ $course->icon_text }}</span>
                        <span class="text-xs font-medium text-slate-500">{{ $course->code }}</span>
                    </div>
                    <span class="bg-slate-100 text-slate-500 text-xs font-medium px-2.5 py-1 rounded-md">{{ $course->sks }} SKS</span>
                </div>

                <h4 class="text-lg font-semibold text-slate-900">{{ $course->title }}</h4>

                <div class="mt-4">
                    <div class="flex justify-between text-xs text-slate-500 mb-2">
                        <span>{{ $done }} of {{ $course->modules->count() }} modules</span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                        <div class="{{ $a['bar'] }} h-full rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                </div>

                @if($course->share_token && $course->isOwnedBy(auth()->id()))
                    <div class="mt-4 flex items-center gap-2" x-data="{ copied: false }">
                        <input type="text" readonly x-ref="link" value="{{ route('shared.show', $course->share_token) }}" onclick="this.select()" aria-label="Share link"
                               class="min-w-0 flex-1 bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs text-slate-600">
                        <button type="button" @click="navigator.clipboard.writeText($refs.link.value); copied = true; setTimeout(() => copied = false, 1500)"
                                class="shrink-0 text-xs font-semibold text-indigo-600 hover:underline">
                            <span x-show="!copied">Copy</span><span x-show="copied" x-cloak>Copied</span>
                        </button>
                    </div>
                @endif
            </div>

            <div class="mt-6 flex items-center justify-between text-xs">
                <div class="flex flex-wrap items-center gap-x-4 gap-y-1">
                    <a href="{{ route('modules.create', $course) }}" class="inline-flex items-center gap-1 text-slate-500 hover:text-indigo-600 font-medium transition">
                        <x-icon name="plus" class="w-3 h-3"/> Add module
                    </a>
                    @if($course->isOwnedBy(auth()->id()))
                    <form method="POST" action="{{ route('courses.destroy', $course) }}"
                          onsubmit="return confirm({{ \Illuminate\Support\Js::from('Delete "'.$course->title.'" with its '.$course->modules->count().' '.\Illuminate\Support\Str::plural('module', $course->modules->count()).', flashcards and everyone\'s progress? This cannot be undone.') }})">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-slate-400 hover:text-red-600 font-medium transition">Delete course</button>
                    </form>
                    @if($course->share_token)
                        <form method="POST" action="{{ route('courses.share.destroy', $course) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-slate-400 hover:text-red-600 font-medium transition">Stop sharing</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('courses.share.store', $course) }}">
                            @csrf
                            <button type="submit" class="text-slate-500 hover:text-indigo-600 font-medium transition">Share link</button>
                        </form>
                    @endif
                    @endif
                </div>
                @if($course->modules->first())
                    <a href="{{ route('modules.show', [$course, $course->modules->first()]) }}" class="inline-flex items-center gap-1 text-indigo-600 font-semibold hover:underline">
                        Open course <x-icon name="arrow-up-right" class="w-3 h-3"/>
                    </a>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endif
@endsection