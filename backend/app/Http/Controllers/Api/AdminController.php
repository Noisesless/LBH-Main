<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Court;
use App\Models\Gallery;
use App\Models\Team;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function storeUser(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'lawyer', 'client'])],
            'username' => ['required', 'string', 'max:64', 'alpha_dash', 'unique:users,username'],
            'full_name' => ['required', 'string', 'max:128'],
            'email' => ['required', 'email', 'max:128', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:128'],
        ]);

        $user = User::create([
            'name' => $validated['full_name'],
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['user' => $this->serializeUser($user)], 201);
    }

    public function updateUser(Request $request, User $user): JsonResponse
    {
        $validated = $request->validate([
            'role' => ['required', 'string', Rule::in(['admin', 'lawyer', 'client'])],
            'username' => ['required', 'string', 'max:64', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'full_name' => ['required', 'string', 'max:128'],
            'email' => ['required', 'email', 'max:128', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'max:128'],
        ]);

        $attrs = [
            'name' => $validated['full_name'],
            'username' => $validated['username'],
            'full_name' => $validated['full_name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if (! empty($validated['password'])) {
            $attrs['password'] = Hash::make($validated['password']);
        }

        $user->update($attrs);

        return response()->json(['user' => $this->serializeUser($user)]);
    }

    public function destroyUser(Request $request, User $user): JsonResponse
    {
        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'Tidak dapat menghapus akun yang sedang login.'], 422);
        }

        $user->delete();

        return response()->json(['success' => true]);
    }

    public function storeCourt(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:128', 'unique:courts,name'],
        ]);

        $court = Court::create($validated);

        return response()->json(['court' => $court], 201);
    }

    public function updateCourt(Request $request, Court $court): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:128', Rule::unique('courts', 'name')->ignore($court->id)],
        ]);

        $court->update($validated);

        return response()->json(['court' => $court]);
    }

    public function destroyCourt(Court $court): JsonResponse
    {
        $court->delete();

        return response()->json(['success' => true]);
    }

    public function storeTeam(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'position' => ['required', 'string', 'max:128'],
            'region' => ['nullable', 'string', 'max:128'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/?[a-zA-Z0-9_\-\/. ()]+)$/'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $imagePath = $request->hasFile('image_file')
            ? $this->storePublicImage($request->file('image_file'), 'teams')
            : ($validated['image'] ?? null);

        $team = Team::create([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'region' => $validated['region'] ?? '',
            'image' => $imagePath,
            'sort_order' => (int) Team::max('sort_order') + 1,
        ]);

        return response()->json(['team' => $team], 201);
    }

    public function updateTeam(Request $request, Team $team): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:128'],
            'position' => ['required', 'string', 'max:128'],
            'region' => ['nullable', 'string', 'max:128'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/?[a-zA-Z0-9_\-\/. ()]+)$/'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
        ]);

        $imagePath = $team->image;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storePublicImage($request->file('image_file'), 'teams');
        } elseif (array_key_exists('image', $validated)) {
            $imagePath = $validated['image'];
        }

        $team->update([
            'name' => $validated['name'],
            'position' => $validated['position'],
            'region' => $validated['region'] ?? '',
            'image' => $imagePath,
        ]);

        return response()->json(['team' => $team]);
    }

    public function destroyTeam(Team $team): JsonResponse
    {
        $this->deleteStoredMedia($team->image);
        $team->delete();

        return response()->json(['success' => true]);
    }

    public function storeGallery(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'caption' => ['nullable', 'string', 'max:255'],
            'css_class' => ['nullable', 'string', 'max:128'],
        ]);

        $imagePath = $this->storePublicImage($request->file('image_file'), 'gallery');

        $gallery = Gallery::create([
            'image' => $imagePath,
            'caption' => $validated['caption'] ?? null,
            'css_class' => $validated['css_class'] ?? '',
            'sort_order' => (int) Gallery::max('sort_order') + 1,
        ]);

        return response()->json(['gallery' => $gallery], 201);
    }

    public function destroyGallery(Gallery $gallery): JsonResponse
    {
        $this->deleteStoredMedia($gallery->image);
        $gallery->delete();

        return response()->json(['success' => true]);
    }

    public function storeArticle(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:64'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/?[a-zA-Z0-9_\-\/. ()]+)$/'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'published_at' => ['nullable', 'date'],
        ]);

        $imagePath = $request->hasFile('image_file')
            ? $this->storePublicImage($request->file('image_file'), 'articles')
            : ($validated['image'] ?? null);

        $article = Article::create([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'] ?? now()->format('Y-m-d'),
        ]);

        return response()->json(['article' => $this->serializeArticle($article)], 201);
    }

    public function updateArticle(Request $request, Article $article): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:64'],
            'content' => ['required', 'string'],
            'image' => ['nullable', 'string', 'max:255', 'regex:/^(https?:\/\/|\/?[a-zA-Z0-9_\-\/. ()]+)$/'],
            'image_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif', 'max:5120'],
            'published_at' => ['nullable', 'date'],
        ]);

        $imagePath = $article->image;
        if ($request->hasFile('image_file')) {
            $imagePath = $this->storePublicImage($request->file('image_file'), 'articles');
        } elseif (array_key_exists('image', $validated)) {
            $imagePath = $validated['image'];
        }

        $article->update([
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'],
            'image' => $imagePath,
            'published_at' => $validated['published_at'] ?? $article->published_at,
        ]);

        return response()->json(['article' => $this->serializeArticle($article)]);
    }

    public function destroyArticle(Article $article): JsonResponse
    {
        $this->deleteStoredMedia($article->image);
        $article->delete();

        return response()->json(['success' => true]);
    }

    private function storePublicImage(UploadedFile $file, string $folder): string
    {
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::uuid()->toString() . '.' . $ext;
        $stored = $file->storeAs("uploads/{$folder}", $filename, 'public');

        return 'media/' . $stored;
    }

    private function deleteStoredMedia(?string $path): void
    {
        if (! $path || ! str_starts_with($path, 'media/uploads/')) {
            return;
        }
        $relative = substr($path, strlen('media/'));
        if (Storage::disk('public')->exists($relative)) {
            Storage::disk('public')->delete($relative);
        }
    }

    private function serializeUser(User $user): array
    {
        return [
            'id' => $user->id,
            'username' => $user->username,
            'full_name' => $user->full_name,
            'email' => $user->email,
            'role' => $user->role,
            'avatar' => $user->avatar,
        ];
    }

    private function serializeArticle(Article $article): array
    {
        return [
            'id' => $article->id,
            'category' => $article->category,
            'title' => $article->title,
            'content' => $article->content,
            'image' => $article->image,
            'created_at' => $article->published_at ?? $article->created_at?->format('Y-m-d'),
        ];
    }
}
