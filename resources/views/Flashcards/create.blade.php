@extends('layouts.bilearn')

@section('content')
<div x-data="{ selectedModules: [], cardCount: 24, mode: 'flashcards', setName: 'Midterm · Study Session' }">
    <div class="mb-8">
        <p class="text-xs text-slate-400 mb-2">My flashcards / Create a study set</p>
        <h1 class="text-3xl font-extrabold text-slate-900">Make it stick.</h1>
        <p class="text-sm text-slate-500 mt-1">Turn the sections you choose into your next study session.</p>
    </div>

    <form action="{{ route('flashcards.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf

        <!-- Left: Course & Section Picker -->
        <div class="lg:col-span-2 bg-white border border-slate-200/80 rounded-3xl p-6">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-base font-bold text-slate-900">Select your material</h2>
                <span class="text-xs font-semibold text-indigo-600" x-text="selectedModules.length + ' sections selected'"></span>
            </div>

            <div class="bg-indigo-50/70 text-indigo-600 text-xs font-medium px-4 py-3 rounded-xl mb-6">
                Mix sections from different courses in the same set.
            </div>

            <div class="space-y-6">
                @foreach($courses as $course)
                    <div class="border-b border-slate-100 pb-5 last:border-none">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm font-bold text-slate-900">{{ $course->title }}</h3>
                            <span class="text-xs text-slate-400">{{ $course->code }} · {{ $course->sks }} SKS</span>
                        </div>

                        <div class="space-y-2.5">
                            @foreach($course->modules as $module)
                                <label class="flex items-center justify-between p-3.5 rounded-2xl border cursor-pointer transition"
                                       :class="selectedModules.includes('{{ $module->id }}') ? 'bg-indigo-50/50 border-indigo-200' : 'bg-white border-slate-200/70 hover:bg-slate-50'">
                                    <div class="flex items-center gap-3.5">
                                        <input type="checkbox" name="module_ids[]" value="{{ $module->id }}" x-model="selectedModules"
                                               class="w-4 h-4 text-indigo-600 rounded border-slate-300 focus:ring-indigo-500">
                                        <div>
                                            <p class="text-sm font-semibold text-slate-800">
                                                {{ str_pad($module->order_number, 2, '0', STR_PAD_LEFT) }} {{ $module->title }}
                                            </p>
                                            <p class="text-xs text-slate-400">{{ $module->subtitle }}</p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-semibold"
                                          :class="selectedModules.includes('{{ $module->id }}') ? 'text-indigo-600' : 'text-slate-400'"
                                          x-text="selectedModules.includes('{{ $module->id }}') ? 'Selected' : 'Select'">
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Study Set Summary Sidebar -->
        <div class="bg-white border border-slate-200/80 rounded-3xl p-6 h-fit sticky top-24">
            <h2 class="text-base font-bold text-slate-900 mb-5">Your study set</h2>

            <div class="mb-5">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Set name</label>
                <input type="text" name="title" x-model="setName" required
                       class="w-full border border-slate-200 rounded-xl px-3.5 py-2.5 text-sm focus:ring-indigo-500">
            </div>

            <div class="mb-5">
                <label class="block text-xs font-semibold text-slate-600 mb-2">Study mode</label>
                <input type="hidden" name="mode" :value="mode">
                <div class="grid grid-cols-2 gap-2 bg-slate-100 p-1 rounded-xl">
                    <button type="button" @click="mode = 'flashcards'"
                            :class="mode === 'flashcards' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500'"
                            class="py-2 text-xs font-semibold rounded-lg transition">Flashcards</button>
                    <button type="button" @click="mode = 'quiz'"
                            :class="mode === 'quiz' ? 'bg-white text-indigo-600 shadow-sm' : 'text-slate-500'"
                            class="py-2 text-xs font-semibold rounded-lg transition">Quick quiz</button>
                </div>
            </div>

            <div class="flex items-center justify-between py-4 border-t border-slate-100 mb-5">
                <span class="text-xs font-semibold text-slate-600">Number of cards</span>
                <div class="flex items-center gap-3 bg-slate-50 border border-slate-200 rounded-xl px-3 py-1.5">
                    <button type="button" @click="if(cardCount > 5) cardCount--" class="text-slate-500 font-bold">-</button>
                    <input type="number" name="card_limit" x-model="cardCount" class="w-10 text-center bg-transparent border-none text-xs font-bold p-0">
                    <button type="button" @click="if(cardCount < 100) cardCount++" class="text-slate-500 font-bold">+</button>
                </div>
            </div>

            <button type="submit" :disabled="selectedModules.length === 0"
                    class="w-full bg-indigo-600 hover:bg-indigo-700 disabled:bg-slate-300 text-white text-sm font-semibold py-3 rounded-xl transition">
                Create <span x-text="cardCount"></span> flashcards →
            </button>
        </div>
    </form>
</div>
@endsection