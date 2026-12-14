@extends('template.main')
@section('title', 'Trash')

@section('content')
<div class="container py-3" style="max-width: 900px;">
    <h1 class="h2 fw-bold mb-4">Trash</h1>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <h5 class="fw-bold mb-3">Users</h5>
    <div class="list-group list-group-flush border-top border-bottom mb-4">
        @forelse($deletedUsers as $user)
            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                    <strong class="me-2">{{ $user->name }}</strong>
                    <small class="text-muted">deleted {{ $user->deleted_at?->diffForHumans() }}</small>
                </div>
                <div class="d-flex gap-3">
                    <form action="{{ route('trash.user.restore', $user->user_id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-link text-success text-decoration-none p-0">
                            Restore
                        </button>
                    </form>

                    <button type="button"
                        class="btn btn-link text-danger text-decoration-none p-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-title="Delete user?"
                        data-message="{{ $user->name }} will be permanently removed and cannot be undone. All of this user's blogs and comments will also be removed."
                        data-action="{{ route('trash.user.force', $user->user_id) }}"
                        data-confirm-label="Delete forever">
                        Delete forever
                    </button>
                </div>
            </div>
        @empty
            <div class="py-3 text-muted">No deleted users in Trash.</div>
        @endforelse
    </div>

    <h5 class="fw-bold mb-3">Blogs</h5>
    <div class="list-group list-group-flush border-top border-bottom">
        @forelse($deletedBlogs as $blog)
            <div class="list-group-item d-flex justify-content-between align-items-center px-0 py-3">
                <div>
                    <strong class="me-1">{{ $blog->title }}</strong>
                    <small class="text-muted">
                        by {{ $blog->user->name ?? 'Unknown' }} &middot; deleted {{ $blog->deleted_at?->diffForHumans() }}
                    </small>
                </div>
                <div class="d-flex gap-3">
                    <form action="{{ route('trash.blog.restore', $blog->blog_id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-link text-success text-decoration-none p-0">
                            Restore
                        </button>
                    </form>

                    <button type="button"
                        class="btn btn-link text-danger text-decoration-none p-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-title="Delete blog?"
                        data-message="&quot;{{ $blog->title }}&quot; will be permanently removed and cannot be undone."
                        data-action="{{ route('trash.blog.force', $blog->blog_id) }}"
                        data-confirm-label="Delete forever">
                        Delete forever
                    </button>
                </div>
            </div>
        @empty
            <div class="py-3 text-muted">No deleted blogs in Trash.</div>
        @endforelse
    </div>
</div>
@endsection