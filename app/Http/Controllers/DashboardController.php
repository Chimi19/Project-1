<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // Fetch posts belonging to the logged-in user
        $posts = Post::where('user_id', auth()->id())->latest()->get();

        return view('dashboard', compact('posts'));
    }
}
