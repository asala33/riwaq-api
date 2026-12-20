<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Artifact;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtifactController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Artifact::with('hall')->latest('id');

        if ($request->filled('hall')) {
            $hallSlug = $request->string('hall');
            $query->whereHas('hall', fn ($q) => $q->where('slug', $hallSlug));
        }

        if ($request->filled('q')) {
            $term = '%' . $request->string('q') . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                  ->orWhere('location', 'like', $term)
                  ->orWhere('description', 'like', $term);
            });
        }

        return response()->json($query->get());
    }

    public function show(Artifact $artifact): JsonResponse
    {
        return response()->json($artifact->load('hall'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'hall_id' => ['required', 'exists:halls,id'],
            'title' => ['required', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'highlights' => ['nullable', 'array'],
            'highlights.*' => ['string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('artifacts', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        $artifact = Artifact::create($validated);

        return response()->json($artifact->load('hall'), 201);
    }

    public function update(Request $request, Artifact $artifact): JsonResponse
    {
        $validated = $request->validate([
            'hall_id' => ['sometimes', 'required', 'exists:halls,id'],
            'title' => ['sometimes', 'required', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'highlights' => ['nullable', 'array'],
            'highlights.*' => ['string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'image_path' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('image')) {
            if ($artifact->image_path && str_starts_with($artifact->image_path, '/storage/')) {
                $oldPath = str_replace('/storage/', '', $artifact->image_path);
                Storage::disk('public')->delete($oldPath);
            }
            $path = $request->file('image')->store('artifacts', 'public');
            $validated['image_path'] = '/storage/' . $path;
        }

        $artifact->update($validated);

        return response()->json($artifact->load('hall'));
    }

    public function destroy(Artifact $artifact): JsonResponse
    {
        if ($artifact->image_path && str_starts_with($artifact->image_path, '/storage/')) {
            $oldPath = str_replace('/storage/', '', $artifact->image_path);
            Storage::disk('public')->delete($oldPath);
        }

        $artifact->delete();

        return response()->json(['deleted' => true]);
    }
}
