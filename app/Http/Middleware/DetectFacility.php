<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\Facility;
use Illuminate\Support\Facades\Log;

class DetectFacility
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Get the authenticated visitor
        $visitor = auth('visitor')->user();

        // Log the visitor to check if the visitor is available
        Log::info('DetectFacility: Visitor detected', ['visitor_id' => $visitor->id]);

        // Attempt to fetch the facility linked to the visitor (if any)
        $facility = null;

        if ($visitor && $visitor->facility_id) {
            // Fetch the facility using the visitor's facility_id
            $facility = Facility::find($visitor->facility_id);
            Log::info('DetectFacility: Facility linked to visitor', ['facility_id' => $facility->id ?? 'None']);
        }

        // If no facility linked to the visitor, use the first facility (kamiti or others)
        if (!$facility) {
            // Fetch the first available facility (or 'kamiti' specifically if required)
            $facility = Facility::first(); // or use ->where('name', 'kamiti')->first();
            Log::info('DetectFacility: No linked facility, using first available facility', ['facility_id' => $facility->id ?? 'None']);
        }

        // Store the facility globally in the app container
        app()->instance('facility', $facility);

        // Proceed to the next request
        return $next($request);
    }
}