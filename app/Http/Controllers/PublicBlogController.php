<?php

namespace App\Http\Controllers;

use App\Models\Blog;

class PublicBlogController extends Controller
{
    public function home()
    {
        $blogs = Blog::where('status', 'published')->latest()->paginate(9);
        return view('public.home', compact('blogs'));
    }

    public function show(Blog $blog)
    {
        abort_if($blog->status !== 'published', 404);
        return view('public.show', compact('blog'));
    }
}
