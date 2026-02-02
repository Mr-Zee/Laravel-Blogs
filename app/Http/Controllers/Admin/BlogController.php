<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $blogs = Blog::with('user')
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest()->paginate(15);

        return view('admin.blogs.index', compact('blogs', 'status'));
    }

    public function show(Blog $blog)
    {
        $blog->load('user');
        return view('admin.blogs.show', compact('blog'));
    }

    public function updateStatus(Request $request, Blog $blog)
    {
        $data = $request->validate([
            'status' => ['required','in:pending,published,rejected'],
        ]);

        $blog->update(['status' => $data['status']]);

        return response()->json(['ok' => true, 'status' => $blog->status]);
    }
}
