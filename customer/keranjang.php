<aside class="fixed right-0 h-[screen)] w-[400px] bg-white shadow-xl z-30 flex flex-col border-l border-slate-200">
        <div class="p-lg border-b border-slate-100 flex justify-between items-center">
            <h2 class="font-headline-md text-on-surface">Current Order</h2>
            <button class="text-slate-400 hover:text-red-500 transition-colors">
                <span class="material-symbols-outlined" data-icon="delete_sweep">delete_sweep</span>
            </button>
        </div>
        <!-- Cart Items -->
        <div class="flex-1 overflow-y-auto p-lg space-y-4">
            <!-- Cart Item 1 -->
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 rounded-lg bg-slate-100 overflow-hidden flex-shrink-0">
                    <img class="w-full h-full object-cover" data-alt="Thumbnail of premium rice sack for checkout sidebar. Bright lighting, minimalist presentation." src="https://lh3.googleusercontent.com/aida-public/AB6AXuBeX91hf1wv5_OImXFNZkJ5931to5OuYX9KAqWGwECFTEDtTr1287XrmcUPfNlqydhu321RcQtUjdwGRP_BuCnaKhh8Eo5rfwhxkRB2xRn4Uoca20R_WBVfxwDZ8jCAGUX-d96QSoL-o4knQdgYts7cZYmvQ8mTc6cbGkA3YPF6p922Mx50gU9upLI-kdJl_FgY0Dkp44dkzn6U7txN5uqzcH-tfNbpaOoPlavqb5VVr1voN99K6baZoqNXWKlJ4TrCaseC_N_WuFmw" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="font-label-lg text-on-surface truncate">Premium Rice 5kg</p>
                    <p class="text-body-sm text-emerald-600 font-semibold">Rp 75,000</p>
                </div>
                <div class="flex items-center gap-2 bg-slate-50 rounded-lg p-1">
                    <button class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded transition-colors"><span class="material-symbols-outlined text-sm" data-icon="remove">remove</span></button>
                    <span class="font-label-lg px-2">1</span>
                    <button class="w-8 h-8 flex items-center justify-center text-slate-600 hover:bg-slate-200 rounded transition-colors"><span class="material-symbols-outlined text-sm" data-icon="add">add</span></button>
                </div>
            </div>
        </div>
        <!-- Payment Summary -->
        <div class="p-lg bg-slate-50 border-t border-slate-200 space-y-3">
            
            <div class="flex justify-between text-headline-sm font-bold text-on-surface pt-2">
                <span>Total</span>
                <span class="text-emerald-700">Rp 102,675</span>
            </div>
            <div class="grid grid-cols-2 gap-3 pt-4">
                <button class="py-4 border border-slate-300 rounded-xl font-label-lg text-slate-600 hover:bg-slate-100 active:scale-[0.98] transition-all">Batalkan Semua</button>
                <button class="py-4 bg-tertiary-container text-on-tertiary-container rounded-xl font-label-lg shadow-lg hover:brightness-105 active:scale-[0.98] transition-all">Pesan</button>
            </div>
        </div>
    </aside>