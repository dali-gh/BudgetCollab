<?php

namespace App\Http\Controllers;

use App\Services\StatsService;
use Illuminate\Http\JsonResponse;

class StatsController extends Controller
{
    public function __invoke(StatsService $stats): JsonResponse
    {
        return response()->json($stats->userSummary(auth()->user()));
    }
}
