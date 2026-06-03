<aside class="hidden h-screen w-56 bg-blue-950 text-white md:block">
    <div class="border-b border-blue-800 p-6">
        <h1 class="text-2xl font-bold">BudgetCollab</h1>
    </div>
    <nav class="space-y-2 p-4">
        <a href="{{ route('dashboard') }}" class="block rounded-lg px-4 py-3 hover:bg-blue-900">Dashboard</a>
        <a href="{{ route('transactions.index') }}" class="block rounded-lg px-4 py-3 hover:bg-blue-900">Transactions</a>
        <a href="{{ route('budgets.index') }}" class="block rounded-lg px-4 py-3 hover:bg-blue-900">Budgets</a>
        <a href="{{ route('collaboration.index') }}" class="block rounded-lg px-4 py-3 hover:bg-blue-900">Collaboration</a>
        <a href="{{ route('categories.index') }}" class="block rounded-lg px-4 py-3 hover:bg-blue-900">Catégories</a>
    </nav>
</aside>
