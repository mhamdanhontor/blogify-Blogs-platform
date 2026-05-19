<?php

namespace App\Http\Controllers\Api;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    // Get all posts
public function index()
{
    return Post::with('user')->latest()->get();
}


    // Store new post (Admin)
public function store(Request $request)
{
    $token = $request->header('Authorization');

    if (!$token) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }

    $email = base64_decode($token);

    // Try user first
    $user = \App\Models\User::where('email', $email)->first();

    // If not user, try admin
    $admin = \App\Models\Admin::where('email', $email)->first();

    if (!$user && !$admin) {
        return response()->json(['message' => 'Invalid token'], 401);
    }

    $post = \App\Models\Post::create([
        'title' => $request->title,
        'content' => $request->content,
        'user_id' => $user ? $user->id : null, // admin posts allowed
    ]);

    return response()->json($post);
}

    // Show single post
public function show(Post $post)
{
    return $post->load('user');
}

    // Update post
    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        $post->update($request->all());
        return $post;
    }

    // Delete post
    public function destroy($id)
    {
        Post::destroy($id);
        return response()->json(['message' => 'Deleted']);
    }
}