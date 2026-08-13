@extends('layouts.app')

@section('content')
    <div class="bg-slate-50 min-h-screen pb-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 sm:pt-12">

            <!-- Back Link -->
            <a href="/"
                class="inline-flex items-center gap-2 text-brand-600 hover:text-brand-800 font-bold mb-8 transition-colors bg-white px-4 py-2 rounded-full shadow-sm border border-brand-100 w-fit">
                <i class="fa-solid fa-arrow-left"></i> Kembali / Ubah Bahan
            </a>

            <!-- Header -->
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-slate-900">Hasil Pencarian</h2>
                <p class="text-slate-500 mt-1">
                    Ditemukan <span class="font-bold text-brand-600">{{ count($results) }}</span> resep yang cocok dengan
                    bahan:
                    <span class="font-semibold text-slate-700">{{ implode(', ', $inputIngredients) }}</span>
                </p>
            </div>

            {{-- Alert jika Gemini AI error --}}
            @if (!empty($aiError))
                <div
                    class="mb-6 flex items-center gap-3 px-5 py-4 bg-amber-50 border border-amber-200 rounded-2xl text-amber-700 text-sm font-medium">
                    <i class="fa-solid fa-triangle-exclamation text-amber-500 text-lg"></i>
                    {{ $aiError }}
                </div>
            @endif

            @if (count($results) > 0)
                @php
                    $dbResults = array_values(
                        array_filter($results, fn($r) => ($r->source ?? 'database') === 'database'),
                    );
                    $aiResults = array_values(array_filter($results, fn($r) => ($r->source ?? 'database') === 'ai'));
                    $spResults = array_values(
                        array_filter($results, fn($r) => ($r->source ?? 'database') === 'spoonacular'),
                    );
                @endphp

                {{-- ── 1. Resep dari Database Lokal ─────────────────────────────────── --}}
                @if (count($dbResults) > 0)
                    <h3 class="text-lg font-bold text-slate-600 mb-4 flex items-center gap-2">
                        <i class="fa-solid fa-database text-slate-400"></i> Dari Resep Tersimpan
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
                        @foreach ($dbResults as $index => $recipe)
                            @php
                                $matchedIngs = collect($recipe->matched_ingredients ?? []);
                                $modalId = 'modal-db-' . $index;
                                $instructions = is_array($recipe->instructions ?? null)
                                    ? $recipe->instructions
                                    : explode("\n", $recipe->instructions ?? '');
                            @endphp
                            <div
                                class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-slate-100 overflow-hidden flex flex-col transition-all duration-300 transform hover:-translate-y-1.5 group">
                                <div
                                    class="h-44 bg-gradient-to-br from-brand-100 to-amber-100 group-hover:from-brand-200 group-hover:to-amber-200 flex items-center justify-center relative overflow-hidden transition-colors">
                                    <div class="absolute inset-0 opacity-25"
                                        style="background-image: radial-gradient(circle at 2px 2px, #f97316 1px, transparent 0); background-size: 20px 20px;">
                                    </div>
                                    <i
                                        class="fa-solid fa-bowl-food text-6xl text-brand-400 group-hover:scale-110 transition-transform duration-500"></i>
                                    @if (!empty($recipe->cooking_time_minutes))
                                        <div
                                            class="absolute top-4 right-4 px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-full text-xs font-bold text-slate-700 flex items-center gap-1.5 shadow-sm">
                                            <i class="fa-regular fa-clock text-amber-500"></i>
                                            {{ $recipe->cooking_time_minutes }} Menit
                                        </div>
                                    @endif
                                </div>
                                <div class="p-6 flex-grow flex flex-col">
                                    <h3
                                        class="text-xl font-bold text-slate-800 mb-2 leading-tight group-hover:text-brand-600 transition-colors">
                                        {{ $recipe->title }}</h3>
                                    <p class="text-slate-500 text-sm mb-5 line-clamp-2">{{ $recipe->description }}</p>

                                    <div class="mt-auto pt-5 border-t border-slate-100">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm font-semibold text-slate-600">Kecocokan Bahan:</span>
                                            @if (($recipe->match_percentage ?? 0) == 100)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <i class="fa-solid fa-check-circle"></i> Lengkap
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    {{ $recipe->match_percentage ?? 0 }}% Cocok
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-1.5 mb-5">
                                            @foreach ($matchedIngs->take(4) as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-md border border-emerald-100">{{ $ingName }}</span>
                                            @endforeach
                                            @if ($matchedIngs->count() > 4)
                                                <span
                                                    class="px-2.5 py-1 bg-slate-50 text-slate-500 text-xs font-medium rounded-md border border-slate-200">+{{ $matchedIngs->count() - 4 }}</span>
                                            @endif
                                        </div>

                                        <button onclick="document.getElementById('{{ $modalId }}').showModal()"
                                            class="flex items-center justify-center gap-2 w-full py-3 bg-slate-50 hover:bg-brand-500 text-slate-700 hover:text-white rounded-xl font-bold transition-all border border-slate-200 hover:border-brand-500">
                                            Lihat Cara Masak <i class="fa-solid fa-arrow-right text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Detail Recipe DB -->
                            <dialog id="{{ $modalId }}"
                                class="modal p-0 rounded-3xl backdrop:bg-slate-900/60 shadow-2xl max-w-2xl w-full">
                                <div class="bg-white p-6 sm:p-8">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span
                                                class="px-3 py-1 bg-brand-100 text-brand-700 rounded-full text-xs font-bold mb-2 inline-block">Database</span>
                                            <h3 class="text-2xl font-bold text-slate-800">{{ $recipe->title }}</h3>
                                        </div>
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>

                                    <p class="text-slate-600 text-sm mb-6">{{ $recipe->description }}</p>

                                    <div class="mb-6">
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-list-check text-brand-500"></i> Bahan-bahan:
                                        </h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($matchedIngs as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-3 py-1 bg-emerald-50 text-emerald-700 text-xs font-semibold rounded-lg border border-emerald-200">{{ $ingName }}</span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-kitchen-set text-brand-500"></i> Langkah-langkah:
                                        </h4>
                                        <ol class="space-y-3 list-decimal list-inside text-slate-700 text-sm">
                                            @foreach ($instructions as $step)
                                                @if (trim($step))
                                                    <li class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                                        {{ trim($step) }}</li>
                                                @endif
                                            @endforeach
                                        </ol>
                                    </div>

                                    <div class="mt-8 text-right">
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </dialog>
                        @endforeach
                    </div>
                @endif

                {{-- ── 2. Rekomendasi AI (Gemini) ─────────────────────────────────── --}}
                @if (count($aiResults) > 0)
                    <div class="flex items-center gap-4 mb-6">
                        <h3 class="text-lg font-bold text-slate-700 flex items-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-wand-magic-sparkles text-violet-500"></i> Rekomendasi dari AI
                        </h3>
                        <div class="flex-grow border-t border-slate-200"></div>
                        <span
                            class="text-xs font-bold px-3 py-1 rounded-full bg-violet-100 text-violet-700 border border-violet-200 whitespace-nowrap">
                            Powered by Gemini
                        </span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6 mb-12">
                        @foreach ($aiResults as $index => $recipe)
                            @php
                                $matchedIngs = collect($recipe->matched_ingredients ?? []);
                                $missingIngs = collect($recipe->missing_ingredients ?? []);
                                $allIngredients = $matchedIngs->concat($missingIngs);
                                $modalId = 'modal-ai-' . $index;
                                $instructions = is_array($recipe->instructions ?? null)
                                    ? $recipe->instructions
                                    : explode("\n", $recipe->instructions ?? '');
                            @endphp
                            <div
                                class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-violet-100 overflow-hidden flex flex-col transition-all duration-300 transform hover:-translate-y-1.5 group">
                                <div
                                    class="h-44 bg-gradient-to-br from-violet-100 to-indigo-100 group-hover:from-violet-200 group-hover:to-indigo-200 flex items-center justify-center relative overflow-hidden transition-colors">
                                    <div class="absolute inset-0 opacity-25"
                                        style="background-image: radial-gradient(circle at 2px 2px, #8b5cf6 1px, transparent 0); background-size: 20px 20px;">
                                    </div>
                                    <i
                                        class="fa-solid fa-robot text-6xl text-violet-400 group-hover:scale-110 transition-transform duration-500"></i>
                                    @if (!empty($recipe->cooking_time_minutes))
                                        <div
                                            class="absolute top-4 right-4 px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-full text-xs font-bold text-slate-700 flex items-center gap-1.5 shadow-sm">
                                            <i class="fa-regular fa-clock text-amber-500"></i>
                                            {{ $recipe->cooking_time_minutes }} Menit
                                        </div>
                                    @endif
                                    <div
                                        class="absolute top-4 left-4 px-3 py-1 bg-violet-500/90 backdrop-blur-sm rounded-full text-xs font-bold text-white flex items-center gap-1">
                                        <i class="fa-solid fa-sparkles text-[10px]"></i> AI
                                    </div>
                                </div>
                                <div class="p-6 flex-grow flex flex-col">
                                    <h3
                                        class="text-xl font-bold text-slate-800 mb-2 leading-tight group-hover:text-violet-600 transition-colors">
                                        {{ $recipe->title }}</h3>
                                    <p class="text-slate-500 text-sm mb-5 line-clamp-2">{{ $recipe->description }}</p>

                                    <div class="mt-auto pt-5 border-t border-slate-100">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm font-semibold text-slate-600">Kecocokan Bahan:</span>
                                            @if (($recipe->match_percentage ?? 0) == 100)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <i class="fa-solid fa-check-circle"></i> Lengkap
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    {{ $recipe->match_percentage ?? 0 }}% Cocok
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-1.5 mb-5">
                                            @foreach ($matchedIngs->take(4) as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-2.5 py-1 bg-violet-50 text-violet-700 text-xs font-medium rounded-md border border-violet-100">{{ $ingName }}</span>
                                            @endforeach
                                            @if ($matchedIngs->count() > 4)
                                                <span
                                                    class="px-2.5 py-1 bg-slate-50 text-slate-500 text-xs font-medium rounded-md border border-slate-200">+{{ $matchedIngs->count() - 4 }}</span>
                                            @endif
                                        </div>

                                        <button onclick="document.getElementById('{{ $modalId }}').showModal()"
                                            class="flex items-center justify-center gap-2 w-full py-3 bg-violet-50 hover:bg-violet-500 text-violet-700 hover:text-white rounded-xl font-bold transition-all border border-violet-200 hover:border-violet-500">
                                            Lihat Cara Masak <i class="fa-solid fa-arrow-right text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Detail Recipe AI -->
                            <dialog id="{{ $modalId }}"
                                class="modal p-0 rounded-3xl backdrop:bg-slate-900/60 shadow-2xl max-w-2xl w-full">
                                <div class="bg-white p-6 sm:p-8">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span
                                                class="px-3 py-1 bg-violet-100 text-violet-700 rounded-full text-xs font-bold mb-2 inline-block">AI
                                                Gemini</span>
                                            <h3 class="text-2xl font-bold text-slate-800">{{ $recipe->title }}</h3>
                                        </div>
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>

                                    <p class="text-slate-600 text-sm mb-6">{{ $recipe->description }}</p>

                                    <div class="mb-6">
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-list-check text-violet-500"></i> Bahan-bahan:
                                        </h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($allIngredients as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-3 py-1 bg-violet-50 text-violet-700 text-xs font-semibold rounded-lg border border-violet-200">{{ $ingName }}</span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-kitchen-set text-violet-500"></i> Langkah-langkah:
                                        </h4>
                                        <ol class="space-y-3 list-decimal list-inside text-slate-700 text-sm">
                                            @foreach ($instructions as $step)
                                                @if (trim($step))
                                                    <li class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                                        {{ trim($step) }}</li>
                                                @endif
                                            @endforeach
                                        </ol>
                                    </div>

                                    <div class="mt-8 text-right">
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </dialog>
                        @endforeach
                    </div>
                @endif

                {{-- ── 3. Resep dari Spoonacular API ─────────────────────────── --}}
                @if (count($spResults) > 0)
                    <div class="flex items-center gap-4 mb-6">
                        <h3 class="text-lg font-bold text-slate-700 flex items-center gap-2 whitespace-nowrap">
                            <i class="fa-solid fa-globe text-sky-500"></i> Resep Internasional (Spoonacular)
                        </h3>
                        <div class="flex-grow border-t border-slate-200"></div>
                        <span
                            class="text-xs font-bold px-3 py-1 rounded-full bg-sky-100 text-sky-700 border border-sky-200 whitespace-nowrap">
                            Global Recipes
                        </span>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        @foreach ($spResults as $index => $recipe)
                            @php
                                $matchedIngs = collect($recipe->matched_ingredients ?? []);
                                $missingIngs = collect($recipe->missing_ingredients ?? []);
                                $allIngredients = $matchedIngs->concat($missingIngs);
                                $modalId = 'modal-sp-' . $index;
                                $instructions = is_array($recipe->instructions ?? null)
                                    ? $recipe->instructions
                                    : explode("\n", $recipe->instructions ?? '');
                            @endphp
                            <div
                                class="bg-white rounded-3xl shadow-sm hover:shadow-xl border border-sky-100 overflow-hidden flex flex-col transition-all duration-300 transform hover:-translate-y-1.5 group">
                                <div class="h-44 bg-slate-100 relative overflow-hidden">
                                    @if (!empty($recipe->image))
                                        <img src="{{ $recipe->image }}" alt="{{ $recipe->title }}"
                                            class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    @else
                                        <div
                                            class="w-full h-full bg-gradient-to-br from-sky-100 to-indigo-100 flex items-center justify-center">
                                            <i class="fa-solid fa-utensils text-5xl text-sky-300"></i>
                                        </div>
                                    @endif
                                    @if (!empty($recipe->cooking_time_minutes))
                                        <div
                                            class="absolute top-4 right-4 px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-full text-xs font-bold text-slate-700 flex items-center gap-1.5 shadow-sm">
                                            <i class="fa-regular fa-clock text-amber-500"></i>
                                            {{ $recipe->cooking_time_minutes }} Menit
                                        </div>
                                    @endif
                                    <div
                                        class="absolute top-4 left-4 px-3 py-1 bg-sky-500/90 backdrop-blur-sm rounded-full text-xs font-bold text-white flex items-center gap-1 shadow-sm">
                                        <i class="fa-solid fa-earth-americas text-[10px]"></i> Spoonacular
                                    </div>
                                </div>
                                <div class="p-6 flex-grow flex flex-col">
                                    <h3
                                        class="text-xl font-bold text-slate-800 mb-2 leading-tight group-hover:text-sky-600 transition-colors">
                                        {{ $recipe->title }}</h3>
                                    <p class="text-slate-500 text-sm mb-5 line-clamp-2">{{ $recipe->description }}</p>

                                    <div class="mt-auto pt-5 border-t border-slate-100">
                                        <div class="flex items-center justify-between mb-3">
                                            <span class="text-sm font-semibold text-slate-600">Kecocokan Bahan:</span>
                                            @if (($recipe->match_percentage ?? 0) == 100)
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                                                    <i class="fa-solid fa-check-circle"></i> Lengkap
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                                                    <i class="fa-solid fa-circle-exclamation"></i>
                                                    {{ $recipe->match_percentage ?? 0 }}% Cocok
                                                </span>
                                            @endif
                                        </div>

                                        <div class="flex flex-wrap gap-1.5 mb-5">
                                            @foreach ($matchedIngs->take(4) as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-2.5 py-1 bg-sky-50 text-sky-700 text-xs font-medium rounded-md border border-sky-100">{{ $ingName }}</span>
                                            @endforeach
                                            @if ($matchedIngs->count() > 4)
                                                <span
                                                    class="px-2.5 py-1 bg-slate-50 text-slate-500 text-xs font-medium rounded-md border border-slate-200">+{{ $matchedIngs->count() - 4 }}</span>
                                            @endif
                                        </div>

                                        <button onclick="document.getElementById('{{ $modalId }}').showModal()"
                                            class="flex items-center justify-center gap-2 w-full py-3 bg-sky-50 hover:bg-sky-500 text-sky-700 hover:text-white rounded-xl font-bold transition-all border border-sky-200 hover:border-sky-500">
                                            Lihat Cara Masak <i class="fa-solid fa-arrow-right text-sm"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Modal Detail Recipe Spoonacular -->
                            <dialog id="{{ $modalId }}"
                                class="modal p-0 rounded-3xl backdrop:bg-slate-900/60 shadow-2xl max-w-2xl w-full">
                                <div class="bg-white p-6 sm:p-8">
                                    <div class="flex justify-between items-start mb-4">
                                        <div>
                                            <span
                                                class="px-3 py-1 bg-sky-100 text-sky-700 rounded-full text-xs font-bold mb-2 inline-block">Spoonacular</span>
                                            <h3 class="text-2xl font-bold text-slate-800">{{ $recipe->title }}</h3>
                                        </div>
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="text-slate-400 hover:text-slate-600 text-xl font-bold p-1">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>

                                    <p class="text-slate-600 text-sm mb-6">{{ $recipe->description }}</p>

                                    <div class="mb-6">
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-list-check text-sky-500"></i> Bahan-bahan:
                                        </h4>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($allIngredients as $ing)
                                                @php
                                                    if (is_array($ing)) {
                                                        $ingName = $ing['name'] ?? json_encode($ing);
                                                    } elseif (is_object($ing)) {
                                                        $ingName = $ing->name ?? json_encode($ing);
                                                    } else {
                                                        $ingName = (string) $ing;
                                                    }
                                                @endphp
                                                <span
                                                    class="px-3 py-1 bg-sky-50 text-sky-700 text-xs font-semibold rounded-lg border border-sky-200">{{ $ingName }}</span>
                                            @endforeach
                                        </div>
                                    </div>

                                    <div>
                                        <h4 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                                            <i class="fa-solid fa-kitchen-set text-sky-500"></i> Langkah-langkah:
                                        </h4>
                                        <ol class="space-y-3 list-decimal list-inside text-slate-700 text-sm">
                                            @foreach ($instructions as $step)
                                                @if (trim($step))
                                                    <li class="bg-slate-50 p-3 rounded-xl border border-slate-100">
                                                        {{ trim($step) }}</li>
                                                @endif
                                            @endforeach
                                        </ol>
                                    </div>

                                    <div class="mt-8 text-right">
                                        <button onclick="document.getElementById('{{ $modalId }}').close()"
                                            class="px-6 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-sm">
                                            Tutup
                                        </button>
                                    </div>
                                </div>
                            </dialog>
                        @endforeach
                    </div>
                @endif
            @else
                <div class="text-center py-24 bg-white rounded-3xl shadow-sm border border-slate-100 max-w-2xl mx-auto">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-face-frown-open text-5xl text-slate-300"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-700 mb-3">Maaf, tidak ada resep yang cocok.</h3>
                    <p class="text-slate-500 mb-8 max-w-md mx-auto">Kami tidak menemukan resep dengan kombinasi bahan
                        tersebut. Coba gunakan bahan yang lebih umum atau kurangi spesifikasinya.</p>
                    <a href="/"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-brand-100 hover:bg-brand-200 text-brand-700 font-bold rounded-xl transition-colors">
                        <i class="fa-solid fa-rotate-left"></i> Ulangi Pencarian
                    </a>
                </div>
            @endif

        </div>
    </div>
@endsection
