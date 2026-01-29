<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class BlogController extends Controller
{
    /**
     * Get all blogs.
     */
    public function index()
    {
        return Blog::with(['author', 'category'])->get();
    }

    /**
     * Get a single blog by ID.
     */
    public function show($id)
    {
        $blog = Blog::with(['author', 'category'])->find($id);

        if (!$blog) {
            return response()->json(['message' => 'Blog not found'], Response::HTTP_NOT_FOUND);
        }

        return $blog;
    }

    /**
     * Create a new blog.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'author_id' => 'required|exists:users,id',
            'category_id' => 'nullable|exists:categories,id',
        ]);

        $blog = Blog::create($validated);

        return response()->json($blog, Response::HTTP_CREATED);
    }

    /**
     * Update a blog.
     */
    public function update(Request $request, $id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return response()->json(['message' => 'Blog not found'], Response::HTTP_NOT_FOUND);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'content' => 'sometimes|string',
            'category_id' => 'sometimes|nullable|exists:categories,id',
            'author_id' => 'sometimes|exists:users,id',
        ]);

        $blog->update($validated);

        return $blog;
    }

    /**
     * Delete a blog.
     */
    public function destroy($id)
    {
        $blog = Blog::find($id);

        if (!$blog) {
            return response()->json(['message' => 'Blog not found'], Response::HTTP_NOT_FOUND);
        }

        $blog->delete();

        return response()->json(['message' => 'Blog deleted successfully'], Response::HTTP_OK);
    }
}
