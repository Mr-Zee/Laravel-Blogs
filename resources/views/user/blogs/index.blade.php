@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="mb-0">My Blogs</h3>
        <a href="{{ route('user.blogs.create') }}" class="btn btn-primary btn-sm">+ Submit Blog</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Status</th>
                        <th style="width:220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr>
                            <td>{{ $blog->title }}</td>
                            <td>
                                <span class="badge bg-{{ $blog->status === 'published' ? 'success' : ($blog->status === 'rejected' ? 'danger' : 'warning') }}">
                                    {{ ucfirst($blog->status) }}
                                </span>
                            </td>
                            <td>
                                @if($blog->status === 'pending')
                                    <a class="btn btn-sm btn-outline-dark" href="{{ route('user.blogs.edit', $blog) }}">Edit</a>

                                    <form method="POST" action="{{ route('user.blogs.destroy', $blog) }}" class="d-inline"
                                          onsubmit="return confirm('Delete this blog?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                @else
                                    <span class="text-muted">No actions</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="text-center p-4">No blogs yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $blogs->links() }}</div>
</div>
@endsection
