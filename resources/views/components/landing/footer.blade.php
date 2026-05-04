{{-- resources/views/components/landing/footer.blade.php --}}
<footer class="bg-gray-50 border-t border-gray-100 px-6 pt-16 pb-8">
    <div class="max-w-6xl mx-auto">
 
        {{-- ── Top grid ── --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-10 mb-12">
 
            {{-- Brand --}}
            <div class="col-span-2 md:col-span-1">
                <a href="/"
                   class="inline-flex items-center gap-2 font-display font-bold text-[#1a1a2e] text-[1rem] mb-3">
                    <span class="w-7 h-7 bg-[#1db98a] rounded-lg flex items-center justify-center">
                        <svg width="13" height="13" viewBox="0 0 13 13" fill="none" aria-hidden="true">
                            <path d="M1.5 6.5h10M6.5 1.5v10" stroke="white" stroke-width="2" stroke-linecap="round"/>
                        </svg>
                    </span>
                    BudgetCollab
                </a>
                <p class="text-sm text-gray-500 leading-relaxed max-w-[26ch]">
                    La solution collaborative pour maîtriser vos finances ensemble.
                </p>
            </div>
 
            {{-- Produit --}}
            <nav aria-label="Produit">
                <h4 class="text-[0.7rem] font-bold tracking-widest uppercase text-gray-400 mb-4">Produit</h4>
                <ul class="space-y-2.5" role="list">
                    <li><a href="#fonctionnalites" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Fonctionnalités</a></li>
                    <li><a href="/security" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Sécurité</a></li>
                    <li><a href="/mobile" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Applications mobiles</a></li>
                </ul>
            </nav>
 
            {{-- Ressources --}}
            <nav aria-label="Ressources">
                <h4 class="text-[0.7rem] font-bold tracking-widest uppercase text-gray-400 mb-4">Ressources</h4>
                <ul class="space-y-2.5" role="list">
                    <li><a href="/blog" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Blog</a></li>
                    <li><a href="/support" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Aide &amp; Support</a></li>
                    <li><a href="/guides" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Guides financiers</a></li>
                </ul>
            </nav>
 
            {{-- Légal --}}
            <nav aria-label="Légal">
                <h4 class="text-[0.7rem] font-bold tracking-widest uppercase text-gray-400 mb-4">Légal</h4>
                <ul class="space-y-2.5" role="list">
                    <li><a href="/privacy" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Confidentialité</a></li>
                    <li><a href="/terms" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">CGU</a></li>
                    <li><a href="/legal" class="text-sm text-gray-500 hover:text-[#1a1a2e] transition-colors">Mentions légales</a></li>
                </ul>
            </nav>
 
        </div>
 
        {{-- ── Bottom bar ── --}}
        <div class="border-t border-gray-100 pt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-gray-400">&copy; {{ date('Y') }} BudgetCollab. Tous droits réservés.</p>
 
            <div class="flex items-center gap-2">
                {{-- Globe --}}
                <a href="#" aria-label="Langue"
                   class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-[#1a1a2e] hover:border-gray-400 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <circle cx="9" cy="9" r="7.5" stroke="currentColor" stroke-width="1.4"/>
                        <path d="M9 1.5C9 1.5 6 5 6 9s3 7.5 3 7.5M9 1.5c0 0 3 3.5 3 7.5s-3 7.5-3 7.5M1.5 9h15" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </a>
                {{-- Chat --}}
                <a href="/support') }}" aria-label="Support"
                   class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-[#1a1a2e] hover:border-gray-400 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <path d="M2 2h14v11H9l-4 3V13H2V2z" stroke="currentColor" stroke-width="1.4" stroke-linejoin="round"/>
                    </svg>
                </a>
                {{-- Email --}}
                <a href="mailto:contact@budgetcollab.fr" aria-label="Email"
                   class="w-8 h-8 flex items-center justify-center rounded-lg border border-gray-200 text-gray-400 hover:text-[#1a1a2e] hover:border-gray-400 transition-colors">
                    <svg width="15" height="15" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <rect x="2" y="4" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.4"/>
                        <path d="M2 6l7 5 7-5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>
                    </svg>
                </a>
            </div>
        </div>
 
    </div>
</footer>