<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LegalCase;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaseController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = LegalCase::with('timelines')->orderByDesc('id');
        if ($user->role === 'client') {
            $query->where(function ($q) use ($user) {
                $q->where('client_id', $user->id)
                    ->orWhere('client_name', $user->full_name);
            });
        }

        return response()->json(['cases' => $query->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'client_name' => ['required', 'string', 'max:128'],
            'client_id' => ['nullable', 'integer', 'exists:users,id'],
            'description' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'in:Open,In Progress,On Hold,Closed'],
            'court' => ['nullable', 'string', 'max:128'],
            'case_number' => ['nullable', 'string', 'max:64'],
            'start_date' => ['nullable', 'date'],
        ]);

        $case = LegalCase::create([
            ...$validated,
            'status' => $validated['status'] ?? 'Open',
            'assigned_to' => $request->user()->id,
        ]);

        return response()->json(['case' => $case->load('timelines')], 201);
    }

    public function updateStatus(Request $request, LegalCase $legalCase): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'status' => ['required', 'string', 'in:Open,In Progress,On Hold,Closed'],
        ]);

        $legalCase->update(['status' => $validated['status']]);

        return response()->json(['case' => $legalCase->load('timelines')]);
    }

    public function addTimeline(Request $request, LegalCase $legalCase): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'date' => ['required', 'date'],
            'activity' => ['required', 'string', 'max:2000'],
        ]);

        $timeline = $legalCase->timelines()->create([
            'date' => $validated['date'],
            'activity' => $validated['activity'],
            'by' => $request->user()->full_name,
        ]);

        return response()->json(['timeline' => $timeline], 201);
    }

    public function destroy(Request $request, LegalCase $legalCase): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $legalCase->delete();

        return response()->json(['success' => true]);
    }
}
