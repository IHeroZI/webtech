<?php

namespace App\Http\Controllers\API;


use App\Http\Controllers\Controller;
use App\Services\PointService;
use Illuminate\Http\Request;
use App\Models\PointHistory;
use App\Models\PointLedger;
class PointController extends Controller
{

    public function index(Request $request)
    {
        $user = $request->user();
        return response()->json([
            'ledgers' => PointLedger::query()
                ->where('user_id', $user->id)
                ->where('balance', '>', 0)
                ->where('expires_at', '>', now())
                ->get(),
            'history' => PointHistory::query()
                ->where('user_id', $user->id)
                ->oldest()
                ->get(),
        ]);
    }
    public function show(Request $request, PointService $pointService) {
        $user = $request->user();
        $totalPoints = $pointService->getTotalPoints($user);
        return response()->json([
            'total_points' => $totalPoints,
        ]);
    }

    public function earn(Request $request, PointService $pointService) {
         $user = $request->user();
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);

        $pointService->earnPoints($user, $validated['amount'], $validated['description'] ?? null);

        return response()->json([
            'message' => 'Points earned successfully',
            'total_points' => $pointService->getTotalPoints($user),
        ]);
    }

    public function redeem(Request $request, PointService $pointService) {
        $user = $request->user();
        $validated = $request->validate([
            'amount' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string', 'max:255'],
        ]);
        
        try {
            
        }

        $pointService->redeemPoints($user, $validated['amount'], $validated['description'] ?? null);

        return response()->json([
            'message' => 'Points redeemed successfully',
            'total_points' => $pointService->getTotalPoints($user),
        ]);
    }

}