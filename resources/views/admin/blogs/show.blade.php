@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('admin.blogs.index') }}" class="btn btn-link px-0">&larr; Back</a>

    <div class="card">
        <div class="card-body">
            <h2>{{ $blog->title }}</h2>
            <div class="text-muted small mb-2">
                Submitted by: {{ $blog->user->email ?? '-' }} | Status: {{ ucfirst($blog->status) }}
            </div>

            @if($blog->image)
                <img src="{{ asset('storage/'.$blog->image) }}" class="img-fluid rounded mb-3">
            @endif

            <div>{!! nl2br(e($blog->content)) !!}</div>
        </div>
    </div>
</div>
@endsection
