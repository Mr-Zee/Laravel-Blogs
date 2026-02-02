@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">Submit Blog</h3>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('user.blogs.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" class="form-control" value="{{ old('title') }}" required>
                    @error('title') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="6" required>{{ old('content') }}</textarea>
                    @error('content') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Image (optional)</label>
                    <input type="file" name="image" class="form-control">
                    @error('image') <div class="text-danger small">{{ $message }}</div> @enderror
                </div>

                <button class="btn btn-dark">Submit</button>
                <a href="{{ route('user.blogs.index') }}" class="btn btn-link">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
