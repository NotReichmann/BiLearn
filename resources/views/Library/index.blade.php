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
    <a href="{{ route('flashcards.create') }}" class="inline-flex items-center gap-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition">
        <x-icon name="plus" class="w-4 h-4"/> Create flashcards
    </a>
</div>

<!-- Top Banner & SKS Overview -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    <!-- Hero Continue Learning Card -->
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

    <!-- SKS Credit Counter Card -->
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

<!-- Filter Bar: Search, Major, Semester -->
<form method="GET" action="{{ route('library.index') }}" class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div class="flex items-center gap-3">
        <h3 class="text-lg font-bold text-slate-900">Your learning library</h3>
        <span class="text-xs text-slate-400">{{ $courses->count() }} courses</span>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search your courses"
               class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm w-64 focus:ring-indigo-500">

        <select name="major_id" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-medium text-slate-700">
            @foreach($majors as $major)
                <option value="{{ $major->id }}" {{ $selectedMajor == $major->id ? 'selected' : '' }}>
                    {{ $major->name }}
                </option>
            @endforeach
        </select>

        <select name="semester" onchange="this.form.submit()" class="bg-white border border-slate-200 rounded-xl px-4 py-2 text-sm font-medium text-slate-700">
            @for($sem = 1; $sem <= 8; $sem++)
                <option value="{{ $sem }}" {{ $selectedSemester == $sem ? 'selected' : '' }}>
                    Semester {{ $sem }}
                </option>
            @endfor
        </select>
    </div>
</form>

<!-- Course Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
    @foreach($courses as $course)
        @php $progress = $course->completionPercentage(auth()->id()); @endphp
        <div class="bg-white border border-slate-200/80 rounded-2xl p-6 hover:shadow-md transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-4">
                    <div class="flex items-center gap-3">
                        <span class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 font-bold text-xs flex items-center justify-center">
                            {{ $course->icon_text }}
                        </span>
                        <span class="text-xs font-semibold text-slate-400">{{ $course->code }}</span>
                    </div>
                    <!-- SKS Badge -->
                    <span class="bg-slate-100 text-slate-600 text-xs font-bold px-2.5 py-1 rounded-lg">
                        {{ $course->sks }} SKS
                    </span>
                </div>

                <h4 class="text-base font-bold text-slate-900">{{ $course->title }}</h4>

                <div class="mt-4">
                    <div class="flex justify-between text-xs text-slate-400 mb-1.5">
                        <span>{{ $course->modules->count() }} modules</span>
                        <span>{{ $progress }}%</span>
                    </div>
                    <div class="w-full bg-slate-100 h-1.5 rounded-full overflow-hidden">
                        <div class="bg-indigo-600 h-full rounded-full" style="width: {{ $progress }}%"></div>
                    </div>
                </div>
            </div>

            <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-400">Modules · Flashcards</span>
                @if($course->modules->first())
                    <a href="{{ route('modules.show', [$course, $course->modules->first()]) }}" class="inline-flex items-center gap-1 text-indigo-600 font-semibold hover:underline">
                        Open course <x-icon name="arrow-up-right" class="w-3 h-3"/>
                    </a>
                @endif
            </div>
        </div>
    @endforeach
</div>
@endsection