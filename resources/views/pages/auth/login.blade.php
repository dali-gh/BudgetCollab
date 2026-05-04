{{-- resources/views/auth/login.blade.php --}}
{{-- <x-layouts.auth title="Connexion — BudgetCollab"> --}}
@extends('layouts.auth')

@section('content')

<main style="
    width: 100%;
    max-width: 440px;
    padding: 3rem 1.25rem 2rem;
    display: flex;
    flex-direction: column;
    align-items: center;
">

    {{-- ── Logo ── --}}
    <x-auth.logo subtitle="Bienvenue. Connectez-vous à votre espace financier." />

    {{-- ── Carte formulaire ── --}}
    <div style="
        width: 100%;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 16px;
        padding: 2rem 1.75rem 1.75rem;
        box-shadow: 0 2px 20px rgba(27,45,79,.07);
        animation: slideUp .35s ease both;
    ">

        {{-- Session errors --}}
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

        @if (session('status'))
            <div style="
                background:#f0faf4; border:1px solid #b7eacb;
                border-radius:8px; padding:.75rem 1rem;
                font-size:.85rem; color:var(--green);
                margin-bottom:1.2rem;
            ">{{ session('status') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}" novalidate>
            @csrf

            {{-- Email --}}
            <x-auth.input-field
                label="Email"
                name="email"
                type="email"
                placeholder="nom@exemple.fr"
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

            {{-- Se souvenir + Mot de passe oublié --}}
            <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:1.4rem;">
                <label style="display:flex; align-items:center; gap:.5rem; cursor:pointer; font-size:.87rem; color:var(--navy);">
                    <input
                        type="checkbox"
                        name="remember"
                        id="remember"
                        {{ old('remember') ? 'checked' : '' }}
                        style="
                            width:16px; height:16px;
                            accent-color: var(--navy);
                            cursor:pointer;
                        "
                    >
                    Se souvenir de moi
                </label>

                @if (Route::has('password.request'))
                    <a
                        href="{{ route('password.request') }}"
                        style="font-size:.87rem; color:var(--muted); text-decoration:none; transition:color .15s;"
                        onmouseover="this.style.color='var(--navy)'"
                        onmouseout="this.style.color='var(--muted)'"
                    >Mot de passe oublié ?</a>
                @endif
            </div>

            {{-- Bouton connexion --}}
            <x-auth.btn-primary color="navy">
                Se connecter
            </x-auth.btn-primary>

        </form>

        {{-- Séparateur --}}
        <div style="
            display:flex; align-items:center; gap:.75rem;
            margin: 1.5rem 0 1.25rem;
            color:var(--muted); font-size:.82rem;
        ">
            <hr style="flex:1; border:none; border-top:1px solid var(--border);">
            Ou continuer avec
            <hr style="flex:1; border:none; border-top:1px solid var(--border);">
        </div>

        {{-- Boutons sociaux --}}
        <div style="display:grid; grid-template-columns:1fr 1fr; gap:.75rem;">

            {{-- Google --}}
            <a
                href="www.google.com"
                style="
                    display:flex; align-items:center; justify-content:center; gap:.5rem;
                    padding:.65rem .5rem;
                    border: 1.5px solid var(--border);
                    border-radius:9px;
                    font-size:.88rem; font-weight:500; color:var(--navy);
                    text-decoration:none;
                    background:var(--surface);
                    transition: border-color .15s, box-shadow .15s;
                "
                onmouseover="this.style.borderColor='var(--navy)'; this.style.boxShadow='0 2px 8px rgba(27,45,79,.1)'"
                onmouseout="this.style.borderColor='var(--border)'; this.style.boxShadow='none'"
            >
                {{-- Google SVG logo --}}
                <svg width="17" height="17" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z" fill="#4285F4"/>
                    <path d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z" fill="#34A853"/>
                    <path d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z" fill="#FBBC05"/>
                    <path d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z" fill="#EA4335"/>
                </svg>
                Google
            </a>

            {{-- Passkey --}}
            <button
                type="button"
                onclick="handlePasskey()"
                style="
                    display:flex; align-items:center; justify-content:center; gap:.5rem;
                    padding:.65rem .5rem;
                    border: 1.5px solid var(--border);
                    border-radius:9px;
                    font-size:.88rem; font-weight:500; color:var(--navy);
                    background:var(--surface);
                    cursor:pointer;
                    transition: border-color .15s, box-shadow .15s;
                "
                onmouseover="this.style.borderColor='var(--navy)'; this.style.boxShadow='0 2px 8px rgba(27,45,79,.1)'"
                onmouseout="this.style.borderColor='var(--border)'; this.style.boxShadow='none'"
            >
                <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="2" y="4" width="20" height="16" rx="2"/>
                    <path d="M9 9h1v6H9M15 9h-2v2h2v1h-2v2h2"/>
                </svg>
                Passkey
            </button>

        </div>

    </div>

    {{-- Lien inscription --}}
    <p style="margin-top:1.5rem; font-size:.9rem; color:var(--muted);">
        Vous n'avez pas de compte ?
        <a
            href="{{ route('register') }}"
            style="color:var(--navy); font-weight:600; text-decoration:none; margin-left:.25rem;"
            onmouseover="this.style.textDecoration='underline'"
            onmouseout="this.style.textDecoration='none'"
        >Inscrivez-vous ici</a>
    </p>

    {{-- Illustration placeholder --}}
    <div style="
        width:100%; max-width:440px;
        height: 180px;
        margin-top: 2rem;
        background: linear-gradient(135deg, #e8edf5 0%, #dde3ed 100%);
        border-radius: 16px;
        display:flex; align-items:center; justify-content:center;
        overflow:hidden;
        position:relative;
    ">
        <svg width="200" height="120" viewBox="0 0 200 120" fill="none" opacity=".35" xmlns="http://www.w3.org/2000/svg">
            <rect x="20" y="30" width="160" height="90" rx="10" fill="var(--navy)"/>
            <rect x="20" y="30" width="160" height="30" rx="10" fill="var(--navy-dark)"/>
            <rect x="35" y="75" width="50" height="8" rx="4" fill="white" opacity=".5"/>
            <rect x="35" y="91" width="80" height="8" rx="4" fill="white" opacity=".3"/>
            <rect x="140" y="48" width="25" height="16" rx="4" fill="white" opacity=".4"/>
        </svg>
    </div>

    {{-- Footer --}}
    <footer style="margin-top:2rem; font-size:.78rem; color:var(--muted); text-align:center; padding-bottom:1.5rem;">
        © {{ date('Y') }} BudgetCollab. Sécurisé par cryptage de niveau bancaire.
    </footer>

</main>

<style>
@keyframes slideUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
</style>

<script>
function handlePasskey() {
    if (window.PublicKeyCredential) {
        // WebAuthn passkey flow — à implémenter selon votre backend
        console.log('Passkey authentication triggered');
    } else {
        alert('Passkey non supporté sur ce navigateur.');
    }
}
</script>
@endsection('content')

{{-- </x-layouts.auth> --}}
