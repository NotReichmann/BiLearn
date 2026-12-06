@extends('layouts.bilearn')

@section('content')
<article class="max-w-4xl mx-auto bg-white border border-slate-200/80 rounded-3xl p-8">
    <p class="text-xs font-semibold text-indigo-600">{{ $course->code }} · Module {{ str_pad($module->order_number, 2, '0', STR_PAD_LEFT) }}</p>
    <h1 class="text-3xl font-extrabold text-slate-900 mt-2">{{ $module->title }}</h1>
    @if($module->subtitle)
        <p class="text-sm text-slate-500 mt-2">{{ $module->subtitle }}</p>
    @endif

    <div class="prose max-w-none mt-8">
        {!! $module->content_html !!}
    </div>

    @if($module->key_idea)
        <div class="mt-8 bg-[#ECF3D8] rounded-2xl p-5">
            <p class="text-xs font-bold uppercase tracking-wider text-slate-700">Key idea</p>
            <p class="text-sm text-slate-700 mt-2">{{ $module->key_idea }}</p>
        </div>
    @endif

    <div class="mt-8 pt-6 border-t border-slate-100 flex items-center justify-between">
        @if($prevModule)
            <a href="{{ route('modules.show', [$course, $prevModule]) }}" class="text-sm text-slate-600 hover:text-indigo-600">← Previous</a>
        @else
            <span></span>
        @endif

        <form method="POST" action="{{ route('modules.complete', $module) }}">
            @csrf
            <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold px-5 py-2.5 rounded-xl">
                Toggle completion
            </button>
        </form>

        @if($nextModule)
            <a href="{{ route('modules.show', [$course, $nextModule]) }}" class="text-sm text-slate-600 hover:text-indigo-600">Next →</a>
        @else
            <span></span>
        @endif
    </div>
</article>
@endsection
