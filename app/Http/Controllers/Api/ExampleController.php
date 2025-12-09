<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

/**
 * @group Legacy - Examples
 *
 * Legacy API endpoints using standard JSON format.
 * These endpoints are maintained for backwards compatibility.
 */
class ExampleController extends Controller
{
    /**
     * List examples
     *
     * Returns an example response demonstrating authenticated API access.
     */
    public function index(Request $request)
    {
        return response()->json([
            'message' => 'Successfully authenticated with client credentials',
            'timestamp' => now()->toIso8601String(),
            'data' => [
                'example' => 'This is a protected API endpoint',
            ],
        ]);
    }

    /**
     * Get example by ID
     *
     * Returns an example resource with the specified ID.
     *
     * @urlParam id string required The example ID. Example: 42
     */
    public function show(Request $request, string $id)
    {
        return response()->json([
            'message' => 'Resource retrieved successfully',
            'id' => $id,
            'timestamp' => now()->toIso8601String(),
        ]);
    }
}
