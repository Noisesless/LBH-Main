<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Court;
use App\Models\Document;
use App\Models\Gallery;
use App\Models\LegalCase;
use App\Models\TaskItem;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $casesQuery = LegalCase::with('timelines')->orderByDesc('id');
        if ($user->role === 'client') {
            $casesQuery->where(function ($q) use ($user) {
                $q->where('client_id', $user->id)
                    ->orWhere('client_name', $user->full_name);
            });
        }
        $cases = $casesQuery->get();
        $caseIds = $cases->pluck('id');

        $tasksQuery = TaskItem::orderByDesc('id');
        if ($user->role === 'client') {
            $tasksQuery->where(function ($q) use ($user, $caseIds) {
                $q->where('assigned_to', $user->id)
                    ->orWhereIn('case_id', $caseIds);
            });
        }

        $docsQuery = Document::orderByDesc('id');
        if ($user->role === 'client') {
            $docsQuery->where(function ($q) use ($user, $caseIds) {
                $q->where('uploaded_by', $user->id)
                    ->orWhereIn('case_id', $caseIds);
            });
        }

        $payload = [
            'tasks' => $tasksQuery->get(),
            'cases' => $cases,
            'documents' => $docsQuery->get()->map(fn (Document $d) => [
                'id' => $d->id,
                'title' => $d->title,
                'type' => $d->type,
                'case_id' => $d->case_id,
                'has_file' => (bool) $d->file_path,
                'original_name' => $d->original_name,
                'date' => $d->created_at?->format('Y-m-d'),
            ]),
            'courts' => Court::orderBy('name')->get(['id', 'name']),
        ];

        if ($isAdmin) {
            $payload['users'] = User::orderBy('id')->get(['id', 'username', 'full_name', 'email', 'role', 'avatar']);
            $payload['teams'] = Team::orderBy('sort_order')->orderBy('id')->get(['id', 'name', 'position', 'region', 'image']);
            $payload['gallery'] = Gallery::orderBy('sort_order')->orderBy('id')->get(['id', 'image', 'caption', 'css_class']);
            $payload['articles'] = Article::orderByDesc('published_at')->orderByDesc('id')->get()->map(fn (Article $a) => [
                'id' => $a->id,
                'category' => $a->category,
                'title' => $a->title,
                'content' => $a->content,
                'image' => $a->image,
                'created_at' => $a->published_at ?? $a->created_at?->format('Y-m-d'),
            ]);
        }

        return response()->json($payload);
    }
}
