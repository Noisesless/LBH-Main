<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Document;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $query = Document::orderByDesc('id');
        if ($user->role === 'client') {
            $caseIds = \App\Models\LegalCase::where('client_id', $user->id)
                ->orWhere('client_name', $user->full_name)
                ->pluck('id');
            $query->where(function ($q) use ($user, $caseIds) {
                $q->where('uploaded_by', $user->id)
                    ->orWhereIn('case_id', $caseIds);
            });
        }

        $docs = $query->get()->map(fn (Document $d) => $this->serialize($d));

        return response()->json(['documents' => $docs]);
    }

    public function upload(Request $request): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', 'string', 'in:Surat Kuasa,Somasi,Gugatan,Akta,Perjanjian,Lainnya'],
            'case_id' => ['nullable', 'integer', 'exists:cases,id'],
            'file' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:10240'],
        ]);

        $filePath = null;
        $originalName = null;
        $mimeType = null;
        $fileSize = null;

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
            $safeName = Str::uuid()->toString() . '.' . $ext;
            $filePath = $file->storeAs('documents', $safeName, 'local');
            $originalName = basename($file->getClientOriginalName());
            $mimeType = $file->getMimeType();
            $fileSize = $file->getSize();
        }

        $doc = Document::create([
            'title' => $validated['title'],
            'type' => $validated['type'],
            'case_id' => $validated['case_id'] ?? null,
            'file_path' => $filePath,
            'original_name' => $originalName,
            'mime_type' => $mimeType,
            'file_size' => $fileSize,
            'uploaded_by' => $request->user()->id,
        ]);

        return response()->json(['document' => $this->serialize($doc)], 201);
    }

    public function download(Request $request, Document $document): StreamedResponse|JsonResponse
    {
        $user = $request->user();
        $allowed = in_array($user->role, ['admin', 'lawyer'], true)
            || $document->uploaded_by === $user->id
            || ($document->legalCase && (
                $document->legalCase->client_id === $user->id
                || $document->legalCase->client_name === $user->full_name
            ));

        if (! $allowed) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if (! $document->file_path || ! Storage::disk('local')->exists($document->file_path)) {
            return response()->json(['message' => 'Berkas fisik belum diunggah untuk dokumen ini.'], 404);
        }

        $downloadName = $document->original_name ?: ($document->title . '.' . pathinfo($document->file_path, PATHINFO_EXTENSION));

        return Storage::disk('local')->download($document->file_path, $downloadName);
    }

    public function destroy(Request $request, Document $document): JsonResponse
    {
        if (! in_array($request->user()->role, ['admin', 'lawyer'], true)) {
            return response()->json(['message' => 'Forbidden.'], 403);
        }

        if ($document->file_path && Storage::disk('local')->exists($document->file_path)) {
            Storage::disk('local')->delete($document->file_path);
        }

        $document->delete();

        return response()->json(['success' => true]);
    }

    private function serialize(Document $d): array
    {
        return [
            'id' => $d->id,
            'title' => $d->title,
            'type' => $d->type,
            'case_id' => $d->case_id,
            'has_file' => (bool) $d->file_path,
            'original_name' => $d->original_name,
            'date' => $d->created_at?->format('Y-m-d'),
        ];
    }
}
