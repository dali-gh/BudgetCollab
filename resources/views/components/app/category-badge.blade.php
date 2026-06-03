@props(['category'])

<span class="inline-flex rounded-full bg-orange-100 px-3 py-1 text-xs font-semibold text-orange-800">
    {{ $category?->icon }} {{ $category?->name ?? 'Sans catégorie' }}
</span>
