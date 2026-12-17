@extends('layouts.bilearn')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-extrabold text-slate-900">My progress</h1>
    <p class="text-sm text-slate-500 mt-1">Every course in your major, semester by semester.</p>
</div>

<div class="bg-white border border-slate-200/80 rounded-3xl p-6 mb-8">
    <div class="flex items-end justify-between">
        <div>
            <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Overall</p>
            <p class="mt-2 text-3xl font-extrabold text-slate-900">{{ $overall }}%</p>
        </div>
        <p class="text-xs text-slate-500">{{ $totalDone }} of {{ $totalModules }} modules completed</p>
    </div>
    <div class="mt-4 h-2 w-full rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ $overall }}%"></div></div>
</div>

@forelse($bySemester as $semester => $rows)
    <section class="mb-8">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Semester {{ $semester }}</h2>
        <div class="bg-white border border-slate-200/80 rounded-3xl divide-y divide-slate-100">
            @foreach($rows as $row)
                <div class="flex items-center gap-6 px-6 py-4">
                    <div class="w-64 shrink-0">
                        <p class="text-sm font-semibold text-slate-900">{{ $row->course->title }}</p>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $row->course->code }} · {{ $row->course->sks }} SKS</p>
                    </div>
                    <div class="flex-1">
                        <div class="flex justify-between text-xs text-slate-400 mb-1.5">
                            <span>{{ $row->done }} of {{ $row->total }} modules</span>
                            <span>{{ $row->percent }}%</span>
                        </div>
                        <div class="h-1.5 w-full rounded-full bg-slate-100"><div class="h-full rounded-full bg-indigo-600" style="width: {{ $row->percent }}%"></div></div>
                    </div>
                    @if($row->next)
                        <a href="{{ route('modules.show', [$row->course, $row->next]) }}" class="inline-flex items-center gap-1 text-xs font-semibold text-indigo-600 hover:underline w-28 justify-end">
                            {{ $row->done > 0 && $row->done < $row->total ? 'Continue' : 'Open course' }} <x-icon name="arrow-up-right" class="w-3 h-3" />
                        </a>
                    @else
                        <span class="w-28"></span>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@empty
    <p class="text-sm text-slate-500">No courses found for your major yet.</p>
@endforelse
@endsection
