{{-- resources/views/components/landing/lifestyle.blade.php --}}
<section class="px-6 py-20">
    <div class="max-w-6xl mx-auto bg-[#0f1f3d] rounded-3xl overflow-hidden grid grid-cols-1 md:grid-cols-2">
 
        {{-- ── Left: copy ── --}}
        <div class="px-10 py-16 flex flex-col justify-center">
            <h2 class="font-display font-bold text-white text-[1.9rem] leading-tight tracking-tight mb-10">
                Pensé pour votre style de vie.
            </h2>
 
            <ul class="space-y-8" role="list">
 
                {{-- Couples --}}
                <li class="flex gap-4 items-start">
                    <span class="w-9 h-9 shrink-0 rounded-xl bg-pink-500/10 text-pink-400 flex items-center justify-center mt-0.5">
                        <svg width="17" height="17" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M9 15.5S2 11.5 2 6.5a4 4 0 0 1 7-2.63A4 4 0 0 1 16 6.5c0 5-7 9-7 9z"
                                  stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-white text-base mb-1">Couples</h3>
                        <p class="text-sm text-white/60 leading-relaxed">
                            Gérez vos charges communes sans friction et préparez vos futurs projets de vie à deux.
                        </p>
                    </div>
                </li>
 
                {{-- Colocations --}}
                <li class="flex gap-4 items-start">
                    <span class="w-9 h-9 shrink-0 rounded-xl bg-[#1db98a]/10 text-[#1db98a] flex items-center justify-center mt-0.5">
                        <svg width="17" height="17" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <circle cx="6.5" cy="6" r="2.5" stroke="currentColor" stroke-width="1.6"/>
                            <circle cx="11.5" cy="6" r="2.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M1 15c0-3 2.5-5 5.5-5s5.5 2 5.5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            <path d="M12.5 10c2.5 0 4.5 2 4.5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-white text-base mb-1">Colocations</h3>
                        <p class="text-sm text-white/60 leading-relaxed">
                            Finis les comptes d'apothicaire. Répartissez équitablement les courses et les factures d'énergie.
                        </p>
                    </div>
                </li>
 
                {{-- Familles --}}
                <li class="flex gap-4 items-start">
                    <span class="w-9 h-9 shrink-0 rounded-xl bg-blue-500/10 text-blue-400 flex items-center justify-center mt-0.5">
                        <svg width="17" height="17" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                            <path d="M9 2L3 5v5c0 3.5 2.5 6.5 6 7.5 3.5-1 6-4 6-7.5V5L9 2z"
                                  stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M6.5 9l2 2 3-3" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <h3 class="font-display font-bold text-white text-base mb-1">Familles</h3>
                        <p class="text-sm text-white/60 leading-relaxed">
                            Enseignez la valeur de l'argent à vos enfants tout en gardant une vue d'ensemble sur le patrimoine familial.
                        </p>
                    </div>
                </li>
 
            </ul>
        </div>
 
        {{-- ── Right: image ── --}}
        <div class="min-h-[400px] md:min-h-0">
            <img
                src="{{ asset('images/lifestyle-people.jpg') }}"
                alt="Famille autour d'un ordinateur"
                class="w-full h-full object-cover"
                loading="lazy"
            >
        </div>
 
    </div>
</section>