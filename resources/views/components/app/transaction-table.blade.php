@props(['transactions'])

<div class="overflow-x-auto rounded-xl border border-gray-200 bg-white">
    <table class="w-full min-w-[720px] text-sm">
        <thead class="bg-gray-50">
            <tr>
                <th class="px-4 py-3 text-left">Date</th>
                <th class="px-4 py-3 text-left">Description</th>
                <th class="px-4 py-3 text-left">Catégorie</th>
                <th class="px-4 py-3 text-right">Montant</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transactions as $transaction)
                <tr class="border-t border-gray-100">
                    <td class="px-4 py-3">{{ $transaction->date->format('d/m/Y') }}</td>
                    <td class="px-4 py-3">{{ $transaction->description }}</td>
                    <td class="px-4 py-3">{{ $transaction->category?->name }}</td>
                    <td class="px-4 py-3 text-right">{{ number_format($transaction->montant, 2) }} DT</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-4 py-6 text-center text-gray-500">Aucune transaction.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
