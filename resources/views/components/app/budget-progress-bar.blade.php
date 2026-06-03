@props(['percentage' => 0])

<div class="h-3 w-full rounded-full bg-gray-200">
    <div class="h-3 rounded-full {{ $percentage >= 100 ? 'bg-red-500' : ($percentage >= 80 ? 'bg-orange-500' : 'bg-green-500') }}" style="width: {{ min($percentage, 100) }}%"></div>
</div>
