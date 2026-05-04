<header
    class="sticky top-0 z-50 bg-white/90 backdrop-blur-md border-b border-gray-100"
    x-data="{ open: false }"
>
    <div class="max-w-6xl mx-auto px-6 py-4 flex items-center gap-8">
 
        {{-- ── Logo ── --}}
        <a href="/"
           class="flex items-center gap-2 font-display font-bold text-[#1a1a2e] text-[1.05rem] shrink-0">
            <span class="w-7 h-7 bg-[#1db98a] rounded-lg flex items-center justify-center">
                <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true">
                    <path d="M1.5 6.5h10M6.5 1.5v10" stroke="white" stroke-width="2" stroke-linecap="round"/>
                </svg>
            </span>
            BudgetCollab
        </a>
 
        {{-- ── Desktop nav links ── --}}
        <nav class="hidden md:flex items-center gap-7 flex-1" aria-label="Navigation principale">
            <a href="#fonctionnalites" class="text-sm font-medium text-gray-500 hover:text-[#1a1a2e] transition-colors">Produit</a>
            <a href="/pricing" class="text-sm font-medium text-gray-500 hover:text-[#1a1a2e] transition-colors">Tarifs</a>
            <a href="/testimonials" class="text-sm font-medium text-gray-500 hover:text-[#1a1a2e] transition-colors">Témoignages</a>
        </nav>
 
        {{-- ── Desktop auth ── --}}
        <div class="hidden md:flex items-center gap-5 ml-auto">
            <a href="/login"
               class="text-sm font-medium text-gray-500 hover:text-[#1a1a2e] transition-colors">
                Se connecter
            </a>
            <a href="/register"
               class="bg-[#0f1f3d] text-white text-sm font-display font-semibold px-5 py-2.5 rounded-lg hover:bg-[#162850] transition-colors">
                S'inscrire
            </a>
        </div>
 
        {{-- ── Mobile burger ── --}}
        <button @click="open = !open"
                class="md:hidden ml-auto flex flex-col gap-[5px] p-1"
                :aria-expanded="open"
                aria-label="Menu">
            <span class="block w-5 h-0.5 bg-[#1a1a2e] rounded transition-all"
                  :class="open ? 'rotate-45 translate-y-[7px]' : ''"></span>
            <span class="block w-5 h-0.5 bg-[#1a1a2e] rounded transition-all"
                  :class="open ? 'opacity-0' : ''"></span>
            <span class="block w-5 h-0.5 bg-[#1a1a2e] rounded transition-all"
                  :class="open ? '-rotate-45 -translate-y-[7px]' : ''"></span>
        </button>
    </div>
 
    {{-- ── Mobile drawer ── --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="md:hidden border-t border-gray-100 bg-white px-6 py-5 flex flex-col gap-1"
         x-cloak>
        <a href="#fonctionnalites" class="text-sm font-medium text-[#1a1a2e] py-2.5 border-b border-gray-50">Produit</a>
        <a href="/pricing" class="text-sm font-medium text-[#1a1a2e] py-2.5 border-b border-gray-50">Tarifs</a>
        <a href="/testimonials" class="text-sm font-medium text-[#1a1a2e] py-2.5 border-b border-gray-100">Témoignages</a>
        <div class="pt-3 flex flex-col gap-2">
            <a href="/login" class="text-sm font-medium text-gray-500 text-center py-2.5 border border-gray-200 rounded-lg">Se connecter</a>
            <a href="/register" class="bg-[#0f1f3d] text-white text-sm font-display font-semibold text-center py-2.5 rounded-lg">S'inscrire</a>
        </div>
    </div>
</header>
 