@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Edit Blog (Pending only)</h3>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('user.blogs.update', $blog) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" class="form-control" value="{{ old('title', $blog->title) }}" required>
                    @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="6" required>{{ old('content', $blog->content) }}</textarea>
                    @error('content') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Replace Image (optional)</label>
                    <input type="file" name="image" class="form-control">
                    @error('image') <div class="text-danger small">{{ $message }}</div> @enderror

                    @if($blog->image)
                        <div class="mt-2">
                            <img src="{{ asset('storage/'.$blog->image) }}" style="height:100px;" class="rounded">
                        </div>
                    @endif
                </div>

                <button class="btn btn-dark">Update</button>
                <a href="{{ route('user.blogs.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
