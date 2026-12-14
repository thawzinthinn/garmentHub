<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\AccessRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccessRequestController extends Controller
{
    public function __construct(AccessRequests $requests)
    {
        parent::__construct($requests);
    }

    public function review(Request $request, string $roleSlug, int $accessRequest): JsonResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
        ]);

        $this->service->reviewRequest(
            $accessRequest,
            (int) $request->user()->getKey(),
            $validated['decision']
        );

        return response()->json(['message' => 'Join request ' . $validated['decision'] . '.']);
    }
}
