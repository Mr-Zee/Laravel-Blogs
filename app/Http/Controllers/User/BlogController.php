<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $blogs = Blog::where('user_id', $request->user()->id)->latest()->paginate(10);
        return view('user.blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('user.blogs.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'content' => ['required','string'],
            'image' => ['nullable','image','max:2048'],
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $data['user_id'] = $request->user()->id;
        $data['status'] = 'pending';

        Blog::create($data);

        return redirect()->route('user.blogs.index')->with('success', 'Blog submitted (Pending).');
    }

    public function edit(Request $request, Blog $blog)
    {
        abort_if($blog->user_id !== $request->user()->id, 403);
        abort_if($blog->status !== 'pending', 403);

        return view('user.blogs.edit', compact('blog'));
    }

    public function update(Request $request, Blog $blog)
    {
        abort_if($blog->user_id !== $request->user()->id, 403);
        abort_if($blog->status !== 'pending', 403);

        $data = $request->validate([
            'title' => ['required','string','max:255'],
            'content' => ['required','string'],
            'image' => ['nullable','image','max:2048'],
        ]);

        if ($request->hasFile('image')) {
            if ($blog->image) Storage::disk('public')->delete($blog->image);
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return redirect()->route('user.blogs.index')->with('success', 'Blog updated.');
    }

    public function destroy(Request $request, Blog $blog)
    {
        abort_if($blog->user_id !== $request->user()->id, 403);
        abort_if($blog->status !== 'pending', 403);

        if ($blog->image) Storage::disk('public')->delete($blog->image);
        $blog->delete();

        return back()->with('success', 'Blog deleted.');
    }
}
