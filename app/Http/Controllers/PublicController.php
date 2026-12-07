<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PublicController extends Controller
{
    public function index()
    {
        $posts = Post::latest()->paginate(20);

        return view('welcome', compact('posts'));
    }

    public function buttons()
    {
        return view('buttons');
    }

    public function show(Post $post)
    {
        return view('posts.show', compact('post'));
    }
}
