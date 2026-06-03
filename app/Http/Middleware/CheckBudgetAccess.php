<?php

namespace App\Http\Middleware;

use App\Models\Budget;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckBudgetAccess
{
    public function handle(Request $request, Closure $next): Response
    {
        $budget = $request->route('budget');

        if ($budget instanceof Budget) {
            abort_unless(auth()->user()?->can('view', $budget), 403);
        }

        return $next($request);
    }
}
