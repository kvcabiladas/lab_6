<?php

namespace App\Http\Controllers;

use App\Models\Post; // <-- Import the Post model
use Illuminate\Http\Request; // <-- Import the Request class

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all posts, ordered by the newest first
        $posts = Post::latest()->get();

        // Pass the posts to the view
        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Just show the create form view
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Create a new post using the validated data
        Post::create($validatedData);

        // Redirect back to the index page with a success message
        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post) // <-- Type-hinting Post tells Laravel to find it automatically
    {
        // Pass the found post to the show view
        return view('posts.show', compact('post'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post)
    {
        // Pass the found post to the edit view
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // Validate the incoming request data
        $validatedData = $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        // Update the existing post with the validated data
        $post->update($validatedData);

        // Redirect back to the show page for this post
        return redirect()->route('posts.show', $post)
                         ->with('success', 'Post updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        // Delete the post
        $post->delete();

        // Redirect back to the index page with a success message
        return redirect()->route('posts.index')
                         ->with('success', 'Post deleted successfully.');
    }
}