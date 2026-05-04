{{-- resources/views/auth/register.blade.php --}}
{{-- <x-layouts.auth title="Inscription — BudgetCollab"> --}}
@extends('layouts.auth')

@section('content')
<main style="
    width: 100%;
    max-width: 460px;
    padding: 3rem 1.25rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
">

    {{-- ── Logo ── --}}
    <x-auth.logo subtitle="Gérez vos finances en toute sérénité." />

    {{-- ── Carte formulaire ── --}}
    <div style="
        width: 100%;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 2px 20px rgba(27,45,79,.07);
        animation: slideUp .35s ease both;
    ">

        {{-- En-tête de la carte --}}
        <div style="
            background: var(--bg);
            border-bottom: 1.5px solid var(--border);
            padding: 1.5rem 1.75rem 1.25rem;
        ">
            <h2 style="font-size:1.35rem; font-weight:700; color:var(--navy); margin-bottom:.3rem;">
                Créer un compte
            </h2>
            <p style="font-size:.9rem; color:var(--muted);">
                Rejoignez votre espace de collaboration financière.
            </p>
        </div>

        {{-- Corps du formulaire --}}
        <div style="padding: 1.75rem;">

            {{-- Erreurs globales --}}
            @if ($errors->any())
                <div style="
                    background:#fff2f2; border:1px solid #ffc5c5;
                    border-radius:8px; padding:.75rem 1rem;
                    font-size:.85rem; color:#c0392b;
                    margin-bottom:1.2rem;
                ">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" novalidate>
                @csrf

                {{-- Nom / Prénom --}}
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:.85rem;">

                    <x-auth.input-field
                        label="Nom"
                        name="last_name"
                        type="text"
                        placeholder="Dupont"
                        :value="old('last_name')"
                        required
                    />

                    <x-auth.input-field
                        label="Prénom"
                        name="first_name"
                        type="text"
                        placeholder="Jean"
                        :value="old('first_name')"
                        required
                    />

                </div>

                {{-- Email --}}
                <x-auth.input-field
                    label="Email"
                    name="email"
                    type="email"
                    placeholder="jean.dupont@exemple.com"
                    icon="email"
                    :value="old('email')"
                    required
                    autofocus
                />

                {{-- Mot de passe --}}
                <x-auth.input-field
                    label="Mot de passe"
                    name="password"
                    type="password"
                    placeholder="••••••••"
                    icon="password"
                    required
                />

                {{-- Confirmation MDP --}}
                <x-auth.input-field
                    label="Confirmer MDP"
                    name="password_confirmation"
                    type="password"
                    placeholder="••••••••"
                    icon="password-confirm"
                    required
                />

                {{-- Bandeau info --}}
                <div style="
                    display:flex; align-items:center; gap:.75rem;
                    background: #eef6ff;
                    border: 1px solid #c3deff;
                    border-radius: 9px;
                    padding: .75rem 1rem;
                    margin: .5rem 0 1.25rem;
                    font-size: .85rem;
                    color: #2c5282;
                ">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#4a90d9" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="flex-shrink:0;">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 16v-4M12 8h.01"/>
                    </svg>
                    Votre compte sera validé par email après l'inscription.
                </div>

                {{-- Bouton créer compte --}}
                <x-auth.btn-primary color="green">
                    
                    Créer mon compte
                </x-auth.btn-primary>
            </form>

        </div>

        {{-- Pied de carte --}}
        <div style="
            border-top: 1.5px solid var(--border);
            padding: 1rem 1.75rem;
            text-align: center;
            font-size:.88rem; color:var(--muted);
        ">
            Déjà membre ?
            <a
                href="{{ route('login') }}"
                style="color:var(--navy); font-weight:600; text-decoration:none; margin-left:.25rem;"
                onmouseover="this.style.textDecoration='underline'"
                onmouseout="this.style.textDecoration='none'"
            >Se connecter</a>
        </div>

    </div>

    {{-- Indicateurs de progression (dots déco) --}}
    <div style="display:flex; gap:.5rem; margin-top:1.5rem;">
        <span style="width:8px; height:8px; border-radius:50%; background:var(--navy); opacity:.35;"></span>
        <span style="width:8px; height:8px; border-radius:50%; background:var(--navy); opacity:.15;"></span>
    </div>

    {{-- Footer --}}
    <footer style="margin-top:1.75rem; font-size:.78rem; color:var(--muted); text-align:center; padding-bottom:1.5rem;">
        © {{ date('Y') }} BudgetCollab. Sécurisé par cryptage de niveau bancaire.
    </footer>

</main>

<style>
@keyframes slideUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>

@endsection('content')
