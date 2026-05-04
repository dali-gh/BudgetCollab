{{-- resources/views/components/landing/hero.blade.php --}}
<section class="bg-gradient-to-br from-gray-50 to-white overflow-hidden px-6 pt-24 pb-20">
    <div class="max-w-6xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-14 items-center">
 
        {{-- ── Left: copy ── --}}
        <div>
            {{-- Badge --}}
            <span class="inline-flex items-center gap-2 bg-[#e6f7f1] text-[#1db98a] text-xs font-display font-semibold px-4 py-1.5 rounded-full mb-6">
                <svg width="13" height="13" viewBox="0 0 14 14" fill="none" aria-hidden="true">
                    <circle cx="7" cy="7" r="6" stroke="#1db98a" stroke-width="1.5"/>
                    <path d="M4.5 7l2 2 3-3" stroke="#1db98a" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Nouveau : Budgets intelligents partagés
            </span>
 
            {{-- Headline --}}
            <h1 class="font-display font-extrabold text-[2.6rem] md:text-[3.2rem] leading-[1.12] tracking-tight text-[#1a1a2e] mb-5">
                Gérez votre<br>
                budget ensemble,<br>
                simplement.
            </h1>
 
            {{-- Sub --}}
            <p class="text-base text-gray-500 leading-relaxed max-w-[42ch] mb-9">
                La plateforme collaborative conçue pour les foyers modernes. Suivez vos dépenses, planifiez vos projets et atteignez vos objectifs financiers en équipe.
            </p>
 
            {{-- CTAs --}}
            <div class="flex flex-wrap gap-3 items-center">
                <a href="/register"
                   class="bg-[#0f1f3d] text-white font-display font-semibold text-sm px-6 py-3.5 rounded-lg hover:bg-[#162850] transition-all hover:-translate-y-px active:translate-y-0">
                    Commencer gratuitement
                </a>
                <a href="#demo"
                   class="inline-flex items-center gap-2 border border-gray-200 text-[#1a1a2e] font-display font-semibold text-sm px-5 py-3 rounded-lg hover:border-gray-400 hover:bg-gray-50 transition-colors">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <circle cx="9" cy="9" r="8" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M7 6.5l4 2.5-4 2.5V6.5z" fill="currentColor"/>
                    </svg>
                    Voir la démo
                </a>
            </div>
        </div>
 
        {{-- ── Right: visual ── --}}
        
        <div class="relative mx-auto max-w-xl px-6 py-10 overflow-visible">
            <img
                {{-- src="{{ asset('images/hero-laptop.png') }}" --}}
                alt="Aperçu de BudgetCollab sur un ordinateur portable"
                class="w-full rounded-2xl shadow-[0_32px_80px_rgba(15,31,61,0.18)]"
                loading="eager"
            >
 
            {{-- Floating card — top left --}}
            <div class="absolute -top-4 -left-5 bg-white rounded-xl shadow-lg px-4 py-3 animate-float">
                <p class="text-[10px] font-medium text-gray-400 mb-0.5">Économies ce mois</p>
                <p class="font-display font-bold text-[#1db98a] text-base leading-none">+342 €</p>
            </div>
 
            {{-- Floating card — bottom right --}}
            <div class="absolute -bottom-3 -right-4 bg-white rounded-xl shadow-lg px-4 py-3 animate-float-delay">
                <p class="text-[10px] font-medium text-gray-400 mb-0.5">Objectif atteint</p>
                <p class="font-display font-bold text-[#1db98a] text-base leading-none">78%</p>
            </div>
        </div>
 
    </div>
</section>