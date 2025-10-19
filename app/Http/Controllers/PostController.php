<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::where('user_id', auth()->id())->latest()->get();
    return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
 public function create()
{
    return view('posts.create');
}

public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required',
    ]);

    Post::create([
        'title' => $request->title,
        'body' => $request->body,
        'user_id' => auth()->id(),
    ]);

    return redirect()->route('posts.index');
}

public function edit(Post $post)
{
    $this->authorize('update', $post);
    return view('posts.edit', compact('post'));
}

public function update(Request $request, Post $post)
{
    $this->authorize('update', $post);

    $request->validate([
        'title' => 'required|string|max:255',
        'body' => 'required',
    ]);

    $post->update($request->only('title', 'body'));

    return redirect()->route('posts.index');
}

public function destroy(Post $post)
{
    $this->authorize('delete', $post);
    $post->delete();

    return redirect()->route('posts.index');
}
}
