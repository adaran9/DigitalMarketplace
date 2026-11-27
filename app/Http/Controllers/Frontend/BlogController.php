<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::published()->latest('published_at')->paginate(9);

        return view('frontend.blog.index', compact('posts'));
    }

    public function show(Post $post): View
    {
        abort_unless($post->published_at && $post->published_at->isPast(), 404);

        $post->load('author:id,name');

        $recent = Post::published()->whereKeyNot($post->id)->latest('published_at')->limit(3)->get();

        return view('frontend.blog.show', compact('post', 'recent'));
    }
}
