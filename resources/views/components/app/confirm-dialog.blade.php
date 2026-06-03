@props(['message' => 'Confirmer cette action ?'])

<button type="submit" onclick="return confirm('{{ $message }}')" {{ $attributes }}>
    {{ $slot }}
</button>
