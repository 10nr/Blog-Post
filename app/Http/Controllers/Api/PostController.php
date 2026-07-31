<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\str;


class PostController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $query = Post::with(['category', 'user'])->latest();

        if (!empty($search)) {
            $query->where('title', 'LIKE', '%' . $search . '%');
        }

        return PostResource::collection($query->paginate(10));
    }

    public function show(Post $post)
    {
        $post->load(['category', 'user']);

        return new PostResource($post);
    }
public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category_id' => 'required|exists:categories,id',
        ]);

        // Generate slug automatically
        $validated['slug'] = Str::slug($validated['title']);

        // Create post associated with the authenticated Sanctum user
        $post = $request->user()->posts()->create($validated);

        return response()->json([
            'message' => 'Post created successfully',
            'data' => new PostResource($post)
        ], 201);
    }
}

