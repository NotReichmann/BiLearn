@extends('layouts.bilearn')

@section('content')
@php
    $catalog = $courses->map(fn ($c) => [
        'id' => $c->id,
        'code' => $c->code,
        'title' => $c->title,
        'sks' => $c->sks,
        'modules' => $c->modules->map(fn ($m) => [
            'id' => (string) $m->id,
            'number' => str_pad($m->order_number, 2, '0', STR_PAD_LEFT),
            'title' => $m->title,
            'subtitle' => $m->subtitle,
        ])->values(),
    ])->values();
@endphp

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('studySetBuilder', (courses) => ({
            courses,
            q: '',
            open: Object.fromEntries(courses.map(c => [c.id, true])),
            selectedModules: [],
            cardCount: 24,
            mode: 'flashcards',
            setName: 'Midterm · Study Session',

            get step() { return this.selectedModules.length ? 2 : 1; },
            get picked() {
                const out = [];
                for (const c of this.courses) {
                    for (const m of c.modules) {
                        if (this.selectedModules.includes(m.id)) out.push({ id: m.id, title: m.title, courseId: c.id });
                    }
                }
                return out;
            },
            get courseCount() { return new Set(this.picked.map(p => p.courseId)).size; },
            get minutes() { return Math.max(1, Math.round((Number(this.cardCount) || 0) * 25 / 60)); },

            moduleVisible(c, m) {
                const q = this.q.trim().toLowerCase();
                if (!q) return true;
                return c.title.toLowerCase().includes(q)
                    || c.code.toLowerCase().includes(q)
                    || m.title.toLowerCase().includes(q)
                    || (m.subtitle || '').toLowerCase().includes(q);
            },
            courseVisible(c) { return c.modules.some(m => this.moduleVisible(c, m)); },
            isSelected(id) { return this.selectedModules.includes(id); },
        }));
    });
</script>

<div x-data="studySetBuilder(@js($catalog))">
    <div class="mb-6">
        <p class="text-xs text-slate-500 mb-3">My flashcards <span class="mx-1.5 text-slate-300">/</span> Create a study set</p>
        <h1 class="text-3xl font-extrabold text-slate-900">Make it stick.</h1>
        <p class="text-sm text-slate-500 mt-1">Turn the sections you choose into your next study session.</p>
    </div>

    {{-- Steps --}}
    <ol class="flex items-center gap-4 mb-8 text-sm" aria-label="Progress">
        <li class="flex items-center gap-2.5" :aria-current="step === 1 ? 'step' : null">
            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold"
                  :class="step === 1 ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-600'">
                <span x-show="step === 1">1</span>
                <x-icon name="check" class="w-3.5 h-3.5" x-show="step > 1" x-cloak />
            </span>
            <span :class="step === 1 ? 'font-semibold text-slate-900' : 'text-slate-600'">Choose material</span>
        </li>
        <span class="w-6 h-px bg-slate-300"></span>
        <li class="flex items-center gap-2.5" :aria-current="step === 2 ? 'step' : null">
            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold"
                  :class="step === 2 ? 'bg-indigo-600 text-white' : 'bg-slate-200 text-slate-500'">2</span>
            <span :class="step === 2 ? 'font-semibold text-slate-900' : 'text-slate-500'">Customize your set</span>
        </li>
        <span class="w-6 h-px bg-slate-300"></span>
        <li class="flex items-center gap-2.5">
            <span class="w-7 h-7 rounded-full flex items-center justify-center text-xs font-semibold bg-slate-200 text-slate-500">3</span>
            <span class="text-slate-500">Start studying</span>
        </li>
    </ol>

    <form action="{{ route('flashcards.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-[1fr_412px] gap-6 items-start">
        @csrf

        {{-- Left: material picker --}}
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Select your material</h2>
                <span class="text-xs font-semibold text-indigo-600" x-text="selectedModules.length + (selectedModules.length === 1 ? ' section selected' : ' sections selected')"></span>
            </div>

            <div class="relative mb-4">
                <x-icon name="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                <input type="text" x-model="q" placeholder="Search courses or sections" aria-label="Search courses or sections"
                       class="w-full h-11 bg-slate-50 border border-slate-200 rounded-xl pl-10 pr-4 text-sm placeholder:text-slate-400 focus:bg-white focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 focus:outline-none">
            </div>

            <div class="bg-indigo-50/70 text-indigo-600 text-xs font-medium px-4 py-3 rounded-xl mb-6">
                Mix sections from different courses in the same set.
            </div>

            @if($courses->isEmpty())
                <p class="text-sm text-slate-500">There are no courses to choose from yet.</p>
            @endif

            <div class="space-y-5">
                <template x-for="c in courses" :key="c.id">
                    <div x-show="courseVisible(c)">
                        <button type="button" @click="open[c.id] = !open[c.id]" :aria-expanded="open[c.id]"
                                class="w-full flex items-center justify-between py-2">
                            <span class="flex items-center gap-3">
                                <span class="w-3 h-0.5 rounded bg-indigo-600"></span>
                                <span class="text-sm font-bold text-slate-900" x-text="c.title"></span>
                            </span>
                            <span class="flex items-center gap-3 text-xs text-slate-400">
                                <span x-text="c.code + ' · ' + c.sks + ' SKS'"></span>
                                <x-icon name="chevron-down" class="w-4 h-4 transition" ::class="open[c.id] ? 'rotate-180' : ''" />
                            </span>
                        </button>

                        <div x-show="open[c.id] || q.trim() !== ''" class="mt-2 space-y-2">
                            <template x-for="m in c.modules" :key="m.id">
                                <label x-show="moduleVisible(c, m)"
                                       class="flex items-center justify-between px-4 py-3 rounded-xl cursor-pointer transition"
                                       :class="isSelected(m.id) ? 'bg-indigo-50/60' : 'hover:bg-slate-50'">
                                    <span class="flex items-center gap-4">
                                        <input type="checkbox" name="module_ids[]" :value="m.id" x-model="selectedModules"
                                               class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                        <span>
                                            <span class="block text-sm font-medium text-slate-800" x-text="m.number + '  ' + m.title"></span>
                                            <span class="block text-xs text-slate-400 mt-0.5" x-text="m.subtitle"></span>
                                        </span>
                                    </span>
                                    <span class="text-xs font-medium" :class="isSelected(m.id) ? 'text-indigo-600' : 'text-slate-400'"
                                          x-text="isSelected(m.id) ? 'Selected' : 'Select'"></span>
                                </label>
                            </template>
                        </div>
                    </div>
                </template>

                <p x-show="q.trim() !== '' && !courses.some(c => courseVisible(c))" x-cloak class="text-sm text-slate-500">
                    No courses or sections match "<span x-text="q"></span>".
                </p>
            </div>

            <a href="{{ route('library.index') }}" class="mt-6 inline-flex items-center gap-1.5 text-xs font-semibold text-indigo-600 hover:underline">
                <x-icon name="plus" class="w-3.5 h-3.5" /> Browse more courses
            </a>
        </div>

        {{-- Right: study set summary --}}
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 lg:sticky lg:top-[108px]">
            <h2 class="text-lg font-bold text-slate-900 mb-5">Your study set</h2>

            <div class="mb-5">
                <label for="title" class="block text-xs font-semibold text-slate-700 mb-2">Set name</label>
                <input id="title" type="text" name="title" x-model="setName" required maxlength="255"
                       class="w-full h-11 border border-slate-200 rounded-xl px-3.5 text-sm focus:border-indigo-500 focus:ring-indigo-500">
            </div>

            <div class="mb-5">
                <span class="block text-xs font-semibold text-slate-700 mb-2">Study mode</span>
                <input type="hidden" name="mode" :value="mode">
                <div class="grid grid-cols-2 gap-1 bg-slate-100 p-1 rounded-xl">
                    <button type="button" @click="mode = 'flashcards'" :aria-pressed="mode === 'flashcards'"
                            :class="mode === 'flashcards' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500'"
                            class="py-2 text-xs font-semibold rounded-lg transition">Flashcards</button>
                    <button type="button" @click="mode = 'quiz'" :aria-pressed="mode === 'quiz'"
                            :class="mode === 'quiz' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500'"
                            class="py-2 text-xs font-semibold rounded-lg transition">Quick quiz</button>
                </div>
            </div>

            <div class="mb-5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2.5">Included material</p>
                <ul class="space-y-1.5 text-xs text-slate-700">
                    <template x-for="p in picked" :key="p.id">
                        <li class="flex items-center gap-2">
                            <x-icon name="check" class="w-3.5 h-3.5 text-indigo-600 shrink-0" />
                            <span x-text="p.title"></span>
                        </li>
                    </template>
                </ul>
                <p x-show="picked.length === 0" class="text-xs text-slate-400">No sections selected yet.</p>
            </div>

            <div class="flex items-center justify-between py-4 border-t border-slate-100">
                <label for="card_limit" class="text-xs font-semibold text-slate-700">Number of cards</label>
                <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5">
                    <button type="button" @click="if (cardCount > 5) cardCount--" class="text-slate-500 hover:text-slate-800" aria-label="Fewer cards">
                        <x-icon name="minus" class="w-3.5 h-3.5" />
                    </button>
                    <input id="card_limit" type="number" name="card_limit" x-model.number="cardCount" min="5" max="100"
                           class="w-10 text-center bg-transparent border-none text-xs font-bold p-0 focus:ring-0 [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none">
                    <button type="button" @click="if (cardCount < 100) cardCount++" class="text-slate-500 hover:text-slate-800" aria-label="More cards">
                        <x-icon name="plus" class="w-3.5 h-3.5" />
                    </button>
                </div>
            </div>

            <p class="text-xs text-slate-400 mb-5" x-show="selectedModules.length > 0">
                <span x-text="courseCount + (courseCount === 1 ? ' course' : ' courses')"></span> ·
                <span x-text="selectedModules.length + (selectedModules.length === 1 ? ' section' : ' sections')"></span> ·
                About <span x-text="minutes"></span> minutes
            </p>

            <button type="submit" :disabled="selectedModules.length === 0"
                    class="w-full h-12 inline-flex items-center justify-center gap-2 bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-semibold rounded-xl transition">
                Create <span x-text="cardCount"></span> flashcards <x-icon name="arrow-right" />
            </button>
        </div>
    </form>
</div>
@endsection
