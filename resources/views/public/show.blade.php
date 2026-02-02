@extends('layouts.app')

@section('content')
<div class="container py-4">
    <a href="{{ route('home') }}" class="btn btn-link px-0">&larr; Back</a>

    <div class="card">
        <div class="card-body">
            <h2 class="mb-3">{{ $blog->title }}</h2>

            @if($blog->image)
                <img src="{{ asset('storage/'.$blog->image) }}" class="img-fluid rounded mb-3">
            @endif

            <div class="text-muted small mb-3">
                Published on {{ $blog->created_at->format('d M Y') }}
            </div>

            <div>{!! nl2br(e($blog->content)) !!}</div>
        </div>
    </div>
</div>
@endsection
