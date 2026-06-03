@props(['members'])

<div class="flex -space-x-2">
    @foreach($members as $member)
        <img src="{{ $member->avatar ?? 'https://api.dicebear.com/7.x/avataaars/svg?seed=default' }}" alt="{{ $member->name }}" class="h-9 w-9 rounded-full border-2 border-white object-cover" title="{{ $member->name }}">
    @endforeach
</div>
