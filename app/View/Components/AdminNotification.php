<?php

namespace App\View\Components;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\View\Component;

class AdminNotification extends Component
{
    public $deletionRequests;
    public $expenseCount;
    public $latestExpenses;
    public $pendingUsers;
    public $pendingList;
    public $totalNotifications;

    public function __construct()
    {
        $this->pendingList = User::where('status', 'pending')
            ->whereNull('deletion_requested_at')
            ->latest()
            ->take(5)
            ->get();

        $this->pendingUsers = User::where('status', 'pending')
            ->whereNull('deletion_requested_at')
            ->count();

        $this->deletionRequests = User::whereNotNull('deletion_requested_at')
            ->latest('deletion_requested_at')
            ->take(5)
            ->get();

        $this->latestExpenses = Transaction::where('type', 'depense')
            ->with('user', 'category')
            ->latest()
            ->take(5)
            ->get();

        $this->expenseCount = Transaction::where('type', 'depense')
            ->whereDate('created_at', today())
            ->count();

        $this->totalNotifications = $this->pendingUsers
            + $this->deletionRequests->count()
            + $this->expenseCount;
    }

    public function render()
    {
        return view('components.admin-notification');
    }
}
