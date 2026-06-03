@extends('layouts.app')

@section('title', $budget->name.' - Budget partagé')

@section('content')
    <div class="mb-6">
        <a href="{{ route('collaboration.index') }}" class="text-sm font-medium text-blue-950 hover:underline">Retour collaboration</a>
        <h1 class="mt-2 text-3xl font-bold text-gray-900">{{ $budget->name }}</h1>
        <p class="text-gray-600">Budget partagé avec {{ $budget->members->count() }} membre(s).</p>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-600">Plafond</p>
            <p class="mt-2 text-2xl font-bold">{{ number_format($budget->plafond_global, 2) }} DT</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-600">Dépenses</p>
            <p class="mt-2 text-2xl font-bold text-red-600">{{ number_format($budget->getTotalSpent(), 2) }} DT</p>
        </div>
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <p class="text-sm text-gray-600">Membres</p>
            <div class="mt-3">
                <x-app.member-list :members="$budget->members" />
            </div>
        </div>
    </div>

    <div class="mt-6">
        <x-app.transaction-table :transactions="$budget->transactions" />
    </div>
@endsection
