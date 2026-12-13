@props(['line1', 'line2'])

<aside class="bg-[#ECEAFD] rounded-3xl p-10 flex flex-col justify-between h-full">
    <div>
        <p class="text-[10px] font-semibold uppercase tracking-[0.12em] text-indigo-600">A little clarity. A lot of possibility.</p>
        <h1 class="mt-6 text-[40px] font-bold leading-[1.15] tracking-tight text-indigo-900">
            {{ $line1 }}<br>{{ $line2 }}
        </h1>
        <p class="mt-4 text-[15px] leading-relaxed text-slate-500 max-w-xs">Your courses, credits, and study tools—finally on the same page.</p>

        {{-- Preview course card --}}
        <div class="mt-6 bg-white rounded-2xl p-5">
            <div class="flex justify-between text-[11px]">
                <span class="text-slate-500">CS201</span>
                <span class="font-semibold text-indigo-600">4 SKS</span>
            </div>
            <p class="mt-3 text-xl font-semibold text-slate-900">Data Structures</p>
            <p class="mt-3 text-xs text-slate-500">6 of 10 modules complete</p>
            <div class="mt-2.5 h-1.5 w-full rounded-full bg-slate-100">
                <div class="h-full w-3/5 rounded-full bg-indigo-600"></div>
            </div>
            <div class="mt-4 flex items-center justify-between text-[11px] text-slate-500">
                <span>Review: Trees &amp; binary search</span>
                <x-icon name="arrow-right" class="w-4 h-4 text-indigo-600" />
            </div>
        </div>

        {{-- Lime accent card --}}
        <div class="mt-3 bg-[#DEF09B] rounded-2xl px-5 py-4 flex [@media(max-height:820px)]:hidden items-center justify-between">
            <div>
                <p class="text-sm font-semibold text-slate-900">Make your knowledge stick.</p>
                <p class="text-xs text-slate-700 mt-0.5">24 flashcards. One focused session.</p>
            </div>
            <x-icon name="arrow-up-right" class="w-5 h-5 text-slate-900" />
        </div>

        <p class="mt-6 flex items-center gap-2 text-[11px] [@media(max-height:760px)]:hidden font-bold tracking-[0.12em] text-indigo-600">
            READ <x-icon name="arrow-right" class="w-3 h-3" /> RECALL <x-icon name="arrow-right" class="w-3 h-3" /> REPEAT
        </p>
    </div>

    <p class="mt-6 text-xs text-slate-500">Made for curious minds. Built around you.</p>
</aside>
