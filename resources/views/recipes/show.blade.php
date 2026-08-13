@extends('layouts.app')

@section('content')
    <div class="bg-slate-50 min-h-screen py-8 sm:py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Back button -->
            <a href="{{ url()->previous() != request()->url() ? url()->previous() : route('recipes.index') }}"
                class="inline-flex items-center gap-2 text-brand-600 hover:text-brand-800 font-bold mb-8 transition-colors bg-white px-4 py-2 rounded-full shadow-sm border border-brand-100 w-fit">
                <i class="fa-solid fa-arrow-left"></i> Kembali
            </a>

            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100">

                <!-- Header Banner Area -->
                <div class="h-64 sm:h-80 relative flex items-center justify-center overflow-hidden bg-slate-900">
                    @if (!empty($recipe->image))
                        <img src="{{ $recipe->image }}" alt="{{ $recipe->title }}"
                            class="absolute inset-0 w-full h-full object-cover opacity-90">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent"></div>
                    @else
                        <div class="absolute inset-0 bg-gradient-to-br from-amber-500 via-orange-500 to-amber-600"></div>
                        <div class="absolute inset-0 opacity-20"
                            style="background-image: radial-gradient(circle at 2px 2px, white 1px, transparent 0); background-size: 20px 20px;">
                        </div>

                        <!-- Icon Fork & Knife -->
                        <div class="relative z-10 flex items-center justify-center">
                            <i
                                class="fa-solid fa-utensils text-white/40 text-8xl sm:text-9xl transform -rotate-6 transition-transform duration-700 hover:scale-105"></i>
                        </div>
                    @endif

                    <!-- Cooking Time Badge (Pojok Kiri Bawah Banner) -->
                    @if ($recipe->cooking_time_minutes)
                        <div class="absolute bottom-6 left-6 sm:bottom-8 sm:left-10 z-20">
                            <div
                                class="flex items-center gap-2 px-4 py-2 bg-white/95 backdrop-blur-sm text-slate-800 rounded-full font-bold text-sm shadow-md border border-white/50">
                                <i class="fa-regular fa-clock text-amber-500"></i>
                                <span>{{ $recipe->cooking_time_minutes }} Menit</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="px-6 py-8 sm:px-12 sm:py-10">
                    <!-- Title & Meta / Source Description -->
                    <div class="mb-10 border-b border-slate-100 pb-8">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 mb-3 tracking-tight leading-tight">
                            {{ $recipe->title }}
                        </h1>
                        <p class="text-sm sm:text-base text-slate-500 font-medium">
                            {{ $recipe->description ?: 'Resep Lezat Pilihan' }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                        <!-- Ingredients List (Kiri) -->
                        <div class="lg:col-span-1">
                            <div class="bg-amber-50/60 rounded-3xl p-6 sm:p-7 border border-amber-100/80 sticky top-24">
                                <h3 class="text-lg font-extrabold text-slate-800 mb-6 flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-brand-500 text-white flex items-center justify-center shadow-sm">
                                        <i class="fa-solid fa-basket-shopping text-sm"></i>
                                    </div>
                                    Bahan-bahan
                                </h3>
                                <ul class="space-y-3.5">
                                    @foreach ($recipe->ingredients as $ingredient)
                                        <li
                                            class="flex justify-between items-center border-b border-amber-200/40 pb-2.5 last:border-0 last:pb-0">
                                            <span
                                                class="text-slate-800 font-medium text-sm capitalize">{{ $ingredient->name }}</span>
                                            <span
                                                class="text-brand-700 font-bold text-xs bg-white px-2.5 py-1 rounded-md shadow-xs border border-amber-100 whitespace-nowrap ml-2">
                                                {{ $ingredient->pivot->amount ?? 'Secukupnya' }}
                                            </span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>

                        <!-- Instructions / Cara Memasak (Kanan) -->
                        <div class="lg:col-span-2">
                            <h3 class="text-xl font-extrabold text-slate-800 mb-6 flex items-center gap-3">
                                <div
                                    class="w-9 h-9 rounded-full bg-slate-800 text-white flex items-center justify-center shadow-sm">
                                    <i class="fa-solid fa-fire-burner text-sm"></i>
                                </div>
                                Cara Memasak
                            </h3>

                            <div class="prose prose-slate max-w-none">
                                @php
                                    // Pemecahan baris jika instruksi dalam format baris baru atau paragraf titik
                                    $rawSteps = preg_split('/\r\n|\r|\n/', $recipe->instructions);
                                    if (count($rawSteps) <= 1) {
                                        $rawSteps = preg_split('/(?<=[.!?])\s+/', $recipe->instructions);
                                    }
                                    $steps = array_filter(array_map('trim', $rawSteps));
                                @endphp

                                <div class="space-y-4">
                                    @php $stepNumber = 1; @endphp
                                    @foreach ($steps as $step)
                                        @php $cleanedStep = preg_replace('/^\d+[\.\)]\s*/', '', $step); @endphp
                                        @if ($cleanedStep)
                                            <div
                                                class="flex gap-4 bg-white p-5 rounded-2xl border border-slate-100 shadow-xs hover:shadow-md transition-all duration-200">
                                                <div
                                                    class="flex-shrink-0 w-8 h-8 rounded-full bg-amber-100 text-amber-600 flex items-center justify-center font-black text-sm border border-amber-200 mt-0.5">
                                                    {{ $stepNumber++ }}
                                                </div>
                                                <div
                                                    class="text-slate-700 text-sm sm:text-base font-normal leading-relaxed pt-1">
                                                    {{ $cleanedStep }}
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>

                            <!-- Tips Footer Banner -->
                            <div
                                class="mt-8 p-5 bg-emerald-50 rounded-2xl border border-emerald-100 flex items-start gap-4">
                                <div
                                    class="w-8 h-8 rounded-full bg-emerald-100 text-emerald-600 flex items-center justify-center flex-shrink-0 mt-0.5">
                                    <i class="fa-solid fa-lightbulb text-sm"></i>
                                </div>
                                <div>
                                    <h4 class="font-bold text-emerald-800 text-sm mb-0.5">Selamat Mencoba!</h4>
                                    <p class="text-emerald-700 text-xs sm:text-sm">Pastikan api kompor disesuaikan dengan
                                        langkah-langkah di atas agar masakan matang sempurna.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
