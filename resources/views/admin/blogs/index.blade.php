@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h3 class="mb-3">All Submitted Blogs</h3>

    <div class="mb-3">
        <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.blogs.index') }}">All</a>
        <a class="btn btn-sm btn-outline-warning" href="{{ route('admin.blogs.index', ['status' => 'pending']) }}">Pending</a>
        <a class="btn btn-sm btn-outline-success" href="{{ route('admin.blogs.index', ['status' => 'published']) }}">Published</a>
        <a class="btn btn-sm btn-outline-danger" href="{{ route('admin.blogs.index', ['status' => 'rejected']) }}">Rejected</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>User</th>
                        <th>Status</th>
                        <th style="width:220px;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($blogs as $blog)
                        <tr id="row-{{ $blog->id }}">
                            <td>{{ $blog->title }}</td>
                            <td>{{ $blog->user->email ?? '-' }}</td>
                            <td>
                                <select class="form-select form-select-sm status-dd" data-id="{{ $blog->id }}">
                                    @foreach(['pending','published','rejected'] as $st)
                                        <option value="{{ $st }}" @selected($blog->status === $st)>{{ ucfirst($st) }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td>
                                <a href="{{ route('admin.blogs.show', $blog) }}" class="btn btn-sm btn-dark">View</a>
                                <span class="small text-muted ms-2" id="msg-{{ $blog->id }}"></span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center p-4">No blogs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">{{ $blogs->links() }}</div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.status-dd').forEach(function (dd) {
        dd.addEventListener('change', async function () {
            const blogId = this.dataset.id;
            const status = this.value;

            const msg = document.getElementById('msg-' + blogId);
            msg.textContent = 'Saving...';

            const res = await fetch(`/admin/blogs/${blogId}/status`, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ status })
            });

            if (res.ok) {
                msg.textContent = 'Saved';
                setTimeout(() => msg.textContent = '', 1200);
            } else {
                msg.textContent = 'Error';
            }
        });
    });
});
</script>
@endsection
