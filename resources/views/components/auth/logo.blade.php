{{-- resources/views/components/auth/logo.blade.php --}}
@props(['subtitle' => null])

<div style="text-align:center; margin-bottom: 2rem;">

    {{-- Icône --}}
    <div style="
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px; height: 56px;
        background: var(--navy);
        border-radius: 14px;
        margin-bottom: 1rem;
        box-shadow: 0 4px 16px rgba(27,45,79,.25);
    ">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <rect x="3" y="6" width="18" height="13" rx="2" stroke="white" stroke-width="1.8"/>
            <rect x="7" y="10" width="6" height="5" rx="1" stroke="white" stroke-width="1.6"/>
            <path d="M3 10h18" stroke="white" stroke-width="1.8"/>
        </svg>
    </div>

    {{-- Marque --}}
    <h1 class="brand-name" style="
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--navy);
        letter-spacing: -.5px;
        margin-bottom: .4rem;
    ">BudgetCollab</h1>

    @if($subtitle)
        <p style="color: var(--muted); font-size: .95rem;">{{ $subtitle }}</p>
    @endif

</div>
