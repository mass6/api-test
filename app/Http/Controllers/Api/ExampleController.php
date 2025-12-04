<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ExampleController extends Controller
{
    /**
     * Example endpoint to demonstrate authenticated API access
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
     * Example endpoint with dynamic data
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
