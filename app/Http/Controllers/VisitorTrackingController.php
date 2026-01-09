<?php

namespace App\Http\Controllers;

use App\Services\VisitorTracker;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class VisitorTrackingController extends Controller
{
    protected VisitorTracker $tracker;

    public function __construct(VisitorTracker $tracker)
    {
        $this->tracker = $tracker;
    }

    /**
     * Track a real visitor (called from JavaScript after interaction)
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function track(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'page' => 'required|string',
            'referrer' => 'nullable|string',
            'timeOnPage' => 'required|integer|min:0',
            'screenSize' => 'nullable|string',
            'language' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid data',
                'errors' => $validator->errors()
            ], 422);
        }

        $tracked = $this->tracker->track($request, $validator->validated());

        return response()->json([
            'success' => true,
            'tracked' => $tracked,
            'message' => $tracked ? 'Visitor tracked successfully' : 'Already tracked or bot detected'
        ]);
    }

    /**
     * Get visitor statistics
     *
     * @return JsonResponse
     */
    public function stats(): JsonResponse
    {
        $stats = $this->tracker->getStats();

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}
