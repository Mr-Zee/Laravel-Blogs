@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Published Blogs</h3>
        <div>
            @auth
                <a href="/dashboard" class="btn btn-outline-secondary btn-sm">Dashboard</a>
            @else
                <a href="/login" class="btn btn-primary btn-sm">Login</a>
            @endauth
        </div>
    </div>

    @if($blogs->count() === 0)
        <div class="alert alert-info">No published blogs yet.</div>
    @else
        <div class="row g-3">
            @foreach($blogs as $blog)
                <div class="col-md-4">
                    <div class="card h-100">
                        @if($blog->image)
                            <img src="{{ asset('storage/'.$blog->image) }}" class="card-img-top" style="height:180px;object-fit:cover;">
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $blog->title }}</h5>
                            <p class="card-text text-muted" style="min-height: 48px;">
                                {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 90) }}
                            </p>
                            <a href="{{ route('blogs.show', $blog) }}" class="btn btn-sm btn-dark">View</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-4">
            {{ $blogs->links() }}
        </div>
    @endif
</div>
@endsection
