@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">Dashboard</h3>
        <div class="text-muted small">
            Logged in as: {{ auth()->user()->email }}
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="alert alert-success mb-0">
                You're logged in!
            </div>
        </div>
    </div>

    <div class="mt-4">
        @if(auth()->user()->role === 'admin')
            <a href="/admin/blogs" class="btn btn-dark">Go to Admin Blogs</a>
        @else
            <a href="/user/blogs" class="btn btn-primary">Go to My Blogs</a>
        @endif
    </div>
</div>
@endsection
