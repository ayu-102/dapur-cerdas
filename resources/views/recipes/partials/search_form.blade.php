<div x-data="{ 
        ingredients: {{ json_encode($initialIngredients ?? []) }},
        newIngredient: '',
        addIngredient(val) {
            let item = val.trim();
            if(item && !this.ingredients.includes(item)) {
                this.ingredients.push(item);
            }
            this.newIngredient = '';
        },
        removeIngredient(index) {
            this.ingredients.splice(index, 1);
        }
    }" 
    class="bg-white p-6 sm:p-8 rounded-3xl shadow-xl border border-white/40 backdrop-blur-sm max-w-3xl mx-auto text-left relative z-10">
    
    <form action="{{ route('recipes.search') }}" method="GET" @submit="if(ingredients.length === 0) { alert('Silakan masukkan minimal satu bahan masakan!'); $event.preventDefault(); }">
        <label for="ingredient-input" class="block text-sm font-semibold text-slate-700 mb-3">Punya bahan apa saja di dapur?</label>
        
        <!-- Input & Add Button -->
        <div class="flex gap-2 mb-4">
            <div class="relative flex-grow">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <i class="fa-solid fa-carrot text-brand-400"></i>
                </div>
                <input 
                    id="ingredient-input"
                    type="text" 
                    x-model="newIngredient" 
                    @keydown.enter.prevent="addIngredient(newIngredient)"
                    class="block w-full pl-11 pr-4 py-3.5 border-2 border-slate-100 rounded-2xl focus:ring-0 focus:border-brand-500 transition-colors bg-slate-50 text-slate-800 placeholder-slate-400 font-medium" 
                    placeholder="Ketik bahan (contoh: Ayam) lalu Enter..."
                >
            </div>
            <button type="button" @click="addIngredient(newIngredient)" class="px-6 py-3 bg-slate-800 hover:bg-slate-700 text-white font-medium rounded-2xl transition-all shadow-md active:scale-95 flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> <span class="hidden sm:inline">Tambah</span>
            </button>
        </div>

        <!-- Quick Suggestions -->
        <div class="mb-6 flex flex-wrap gap-2 items-center text-sm">
            <span class="text-slate-500 font-medium mr-1">Saran Cepat:</span>
            <template x-for="sug in ['Telur', 'Bawang Merah', 'Bawang Putih', 'Kecap', 'Tahu', 'Cabai']">
                <button type="button" @click="addIngredient(sug)" class="px-3.5 py-1.5 bg-brand-50 text-brand-700 hover:bg-brand-100 hover:scale-105 rounded-full border border-brand-200 transition-all font-medium">
                    + <span x-text="sug"></span>
                </button>
            </template>
        </div>

        <!-- Tags Display -->
        <div class="flex flex-wrap gap-2 mb-8 min-h-[44px] p-4 bg-slate-50 rounded-2xl border border-slate-100">
            <template x-for="(ing, index) in ingredients" :key="index">
                <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-brand-500 text-white rounded-full text-sm font-semibold shadow-sm transition-all animate-fade-in-up">
                    <span x-text="ing"></span>
                    <button type="button" @click="removeIngredient(index)" class="hover:text-brand-200 focus:outline-none bg-black/10 rounded-full w-5 h-5 flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-xs"></i>
                    </button>
                    <!-- Hidden input for form submission -->
                    <input type="hidden" name="ingredients[]" :value="ing">
                </span>
            </template>
            <div x-show="ingredients.length === 0" class="text-slate-400 text-sm flex items-center italic w-full">
                Bahan yang dipilih akan muncul di sini...
            </div>
        </div>

        <button type="submit" class="w-full py-4 bg-gradient-to-r from-brand-500 to-amber-500 hover:from-brand-600 hover:to-amber-600 text-white rounded-2xl font-bold text-lg shadow-lg shadow-brand-500/30 transform hover:-translate-y-1 transition-all flex justify-center items-center gap-2">
            <i class="fa-solid fa-magnifying-glass"></i> Cari Resep Sekarang
        </button>
    </form>
</div>
