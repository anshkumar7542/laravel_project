<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Feedback;
use App\Models\Ticket;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * UNIT VI: REST API examples.
 *
 * These methods return JSON only and are registered in routes/api.php.
 */
class SyllabusApiController extends Controller
{
    public function feedback(): JsonResponse
    {
        return response()->json([
            'data' => Feedback::with('user:id,name,email')
                ->latest()
                ->take(10)
                ->get(),
        ]);
    }

    public function storeTicket(Request $request): JsonResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'priority' => ['required', 'in:urgent,normal,low'],
        ]);

        $ticket = Ticket::create($data);

        return response()->json([
            'message' => 'Ticket created through REST API.',
            'data' => $ticket,
        ], 201);
    }
}
