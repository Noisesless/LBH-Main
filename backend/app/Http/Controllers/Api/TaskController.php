<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TaskItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = TaskItem::orderByDesc('id');
        if ($user->role === 'client') {
            $caseIds = \App\Models\LegalCase::where('client_id', $user->id)
                ->orWhere('client_name', $user->full_name)
                ->pluck('id');
            $query->where(function ($q) use ($user, $caseIds) {
                $q->where('assigned_to', $user->id)
                    ->orWhereIn('case_id', $caseIds);
            });
        }

        return response()->json(['tasks' => $query->get()]);
    }

    public function store(Request $request): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Sidang,Dokumen,Konsultasi,Laporan,Mediasi'],
            'priority' => ['required', 'string', 'in:Tinggi,Sedang,Rendah'],
            'date' => ['nullable', 'date'],
            'case_id' => ['nullable', 'integer', 'exists:cases,id'],
        ]);

        $task = TaskItem::create([
            ...$validated,
            'status' => 'pending',
            'assigned_to' => $request->user()->id,
        ]);

        return response()->json(['task' => $task], 201);
    }

    public function toggle(Request $request, TaskItem $task): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $task->update([
            'status' => $task->status === 'completed' ? 'pending' : 'completed',
        ]);

        return response()->json(['task' => $task]);
    }

    public function destroy(Request $request, TaskItem $task): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $task->delete();

        return response()->json(['success' => true]);
    }
}
