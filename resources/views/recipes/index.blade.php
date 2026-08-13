@extends('layouts.app')

@section('content')
    <div
        class="relative overflow-hidden bg-gradient-to-b from-brand-100 to-brand-50 min-h-[calc(100vh-140px)] flex items-center">
        <!-- Decorative background blobs -->
        <div
            class="absolute top-10 left-10 w-72 h-72 bg-brand-400 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob">
        </div>
        <div
            class="absolute top-10 right-20 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-30 animate-blob animation-delay-2000">
        </div>
        <div
            class="absolute -bottom-8 left-1/3 w-72 h-72 bg-emerald-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-4000">
        </div>

        <div class="relative max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center w-full py-12">
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-brand-100 text-brand-700 font-medium mb-8 border border-brand-200 shadow-sm">
                <i class="fa-solid fa-wand-magic-sparkles"></i> Solusi Masak Praktis
            </div>

            <h1 class="text-5xl sm:text-7xl font-extrabold text-slate-900 tracking-tight mb-6 leading-tight">
                Bahan di kulkas <br class="hidden sm:block">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-amber-500">ada apa saja?</span>
            </h1>

            <p class="text-lg sm:text-xl text-slate-600 mb-6 max-w-2xl mx-auto leading-relaxed">
                Tidak perlu bingung mau masak apa. Masukkan bahan yang Anda miliki, dan kami akan carikan resep lezat yang
                bisa langsung Anda buat hari ini.
            </p>

            <!-- Badge Petunjuk Bahasa untuk Resep Spoonacular -->
            <div
                class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-sky-50/90 backdrop-blur-sm text-sky-700 text-xs sm:text-sm font-semibold mb-10 border border-sky-200/80 shadow-sm">
                <i class="fa-solid fa-earth-americas text-sky-500 text-base"></i>
                <span><strong>Tips:</strong> Gunakan Bahasa Inggris (contoh: <i>egg, chicken, rice</i>) untuk pencarian
                    resep internasional.</span>
            </div>

            @include('recipes.partials.search_form', ['initialIngredients' => []])
        </div>
    </div>
@endsection
