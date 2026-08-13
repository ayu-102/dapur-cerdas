{{-- Partial: Recipe Card --}}
{{-- Mendukung resep dari DB (source='database') maupun AI (source='ai') --}}

@php
    $isAi = ($recipe->source ?? 'database') === 'ai';
@endphp

<div class="bg-white rounded-3xl shadow-sm hover:shadow-xl border {{ $isAi ? 'border-violet-100' : 'border-slate-100' }} overflow-hidden flex flex-col transition-all duration-300 transform hover:-translate-y-1.5 group">
    <!-- Card Header -->
    <div class="h-44 {{ $isAi ? 'bg-gradient-to-br from-violet-100 to-indigo-100 group-hover:from-violet-200 group-hover:to-indigo-200' : 'bg-gradient-to-br from-brand-100 to-amber-100 group-hover:from-brand-200 group-hover:to-amber-200' }} flex items-center justify-center relative overflow-hidden transition-colors">
        <div class="absolute inset-0 opacity-25" style="background-image: radial-gradient(circle at 2px 2px, {{ $isAi ? '#8b5cf6' : '#f97316' }} 1px, transparent 0); background-size: 20px 20px;"></div>

        <i class="fa-solid {{ $isAi ? 'fa-robot text-violet-400' : 'fa-bowl-food text-brand-400' }} text-6xl group-hover:scale-110 transition-transform duration-500"></i>

        <!-- Time Badge -->
        @if($recipe->cooking_time_minutes)
            <div class="absolute top-4 right-4 px-3 py-1.5 bg-white/95 backdrop-blur-sm rounded-full text-xs font-bold text-slate-700 flex items-center gap-1.5 shadow-sm">
                <i class="fa-regular fa-clock text-amber-500 text-sm"></i> {{ $recipe->cooking_time_minutes }} Menit
            </div>
        @endif

        <!-- AI Badge -->
        @if($isAi)
            <div class="absolute top-4 left-4 px-3 py-1.5 bg-violet-500/90 backdrop-blur-sm rounded-full text-xs font-bold text-white flex items-center gap-1.5 shadow-sm">
                <i class="fa-solid fa-wand-magic-sparkles"></i> AI
            </div>
        @endif
    </div>

    <!-- Card Body -->
    <div class="p-6 flex-grow flex flex-col">
        <h3 class="text-xl font-bold text-slate-800 mb-2 leading-tight {{ $isAi ? 'group-hover:text-violet-600' : 'group-hover:text-brand-600' }} transition-colors">
            {{ $recipe->title }}
        </h3>
        <p class="text-slate-500 text-sm mb-5 line-clamp-2">{{ $recipe->description }}</p>

        <!-- Match Indicator -->
        <div class="mt-auto pt-5 border-t border-slate-100">
            <div class="flex items-center justify-between mb-4">
                <span class="text-sm font-semibold text-slate-600">Kecocokan Bahan:</span>
                @if($recipe->match_percentage == 100)
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-200">
                        <i class="fa-solid fa-check-circle"></i> Lengkap
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-xs font-bold bg-amber-50 text-amber-600 border border-amber-200">
                        <i class="fa-solid fa-circle-exclamation"></i> {{ $recipe->match_percentage }}% (Kurang)
                    </span>
                @endif
            </div>

            <!-- Matched/Missing Pills -->
            <div class="flex flex-wrap gap-2 mb-6">
                @foreach($recipe->matched_ingredients->take(3) as $ing)
                    @php $ingName = is_string($ing) ? $ing : $ing->name; @endphp
                    <span class="px-2.5 py-1 bg-emerald-50 text-emerald-700 text-xs font-medium rounded-md border border-emerald-100">{{ $ingName }}</span>
                @endforeach
                @if($recipe->matched_ingredients->count() > 3)
                    <span class="px-2.5 py-1 bg-slate-50 text-slate-500 text-xs font-medium rounded-md border border-slate-200">
                        +{{ $recipe->matched_ingredients->count() - 3 }} lainnya
                    </span>
                @endif
            </div>

            {{-- Tombol detail: hanya aktif untuk resep database; AI tampilkan modal/inline --}}
            @if(!$isAi && $recipe->id)
                <a href="{{ route('recipes.show', $recipe->id) }}" class="flex items-center justify-center gap-2 w-full py-3 bg-slate-50 hover:bg-brand-500 text-slate-700 hover:text-white rounded-xl font-bold transition-all border border-slate-200 hover:border-brand-500">
                    Lihat Cara Masak <i class="fa-solid fa-arrow-right text-sm"></i>
                </a>
            @else
                {{-- AI: tampilkan instruksi langsung dalam accordion --}}
                <div x-data="{ open: false }">
                    <button type="button" @click="open = !open" class="flex items-center justify-center gap-2 w-full py-3 bg-violet-50 hover:bg-violet-500 text-violet-700 hover:text-white rounded-xl font-bold transition-all border border-violet-200 hover:border-violet-500">
                        <i class="fa-solid fa-book-open text-sm"></i>
                        <span x-text="open ? 'Sembunyikan' : 'Lihat Cara Masak'"></span>
                        <i class="fa-solid fa-chevron-down text-xs transition-transform" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open" x-transition class="mt-4 space-y-3">
                        @php $steps = explode("\n", $recipe->instructions); @endphp
                        @php $stepNum = 1; @endphp
                        @foreach($steps as $step)
                            @php $cleanStep = trim($step); @endphp
                            @if($cleanStep)
                                <div class="flex gap-3">
                                    <div class="flex-shrink-0 w-8 h-8 rounded-full bg-violet-100 text-violet-600 flex items-center justify-center font-black text-sm border border-violet-200">
                                        {{ $stepNum++ }}
                                    </div>
                                    <p class="pt-1 text-slate-600 text-sm leading-relaxed">
                                        {{ preg_replace('/^\d+[\.\)]\s*/', '', $cleanStep) }}
                                    </p>
                                </div>
                            @endif
                        @endforeach

                        @if($recipe->missing_ingredients->count() > 0)
                            <div class="mt-4 p-3 bg-amber-50 rounded-xl border border-amber-100">
                                <p class="text-xs font-bold text-amber-700 mb-2"><i class="fa-solid fa-cart-shopping mr-1"></i> Bahan yang perlu dibeli:</p>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach($recipe->missing_ingredients as $missing)
                                        <span class="px-2 py-0.5 text-xs font-medium bg-amber-100 text-amber-800 rounded-full">{{ $missing }}</span>
                                    @endforeach
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
