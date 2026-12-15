@extends('template.main')
@section('title', $blog->title)

@section('content')
<div class="container py-3" style="max-width: 820px;">
    @if (session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-start">
                <h1 class="h3 fw-bold mb-2">{{ $blog->title }}</h1>

                <button type="button"
                    class="btn btn-link text-danger text-decoration-none p-0"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteConfirmModal"
                    data-title="Delete blog?"
                    data-message="&quot;{{ $blog->title }}&quot; will be moved to Trash, and can be restored."
                    data-action="{{ route('blog.destroy', $blog->blog_id) }}"
                    data-confirm-label="Delete">
                    Delete
                </button>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 text-muted small mb-4">
                <span>{{ $blog->user->name ?? 'Unknown Author' }}</span>

                @if($blog->category && $blog->category->category_name !== 'No Category')
                <span class="badge bg-primary-subtle text-primary-emphasis">
                    {{ $blog->category->category_name }}
                </span>
                @endif

                @foreach($blog->tags as $tag)
                <a href="{{ route('blog.list', ['tag' => $tag->tag_name]) }}"
                    class="badge bg-info-subtle text-info-emphasis text-decoration-none">
                    {{ $tag->tag_name }}
                </a>
                @endforeach

                <span>{{ $blog->created_at?->format('M j, Y') }}</span>
            </div>

            <div class="blog-body">
                {!! strip_tags($blog->body, '<p><br><b><strong><i><em><u>
                                        <ul>
                                            <ol>
                                                <li><a>
                                                        <h1>
                                                            <h2>
                                                                <h3>
                                                                    <h4>
                                                                        <blockquote><code>
                                                                                <pre>') !!}
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Comments ({{ $blog->comments->count() }})</h5>

    @forelse($blog->comments as $comment)
        <div class="card mb-2">
            <div class="card-body py-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div>
                        <strong class="me-2">{{ $comment->user->name ?? 'Unknown User' }}</strong>
                        {{-- diffForHumans() -> hal. "2 minutes ago" --}}
                        <small class="text-muted">{{ $comment->created_at?->diffForHumans() }}</small>
                    </div>

                    <button type="button"
                        class="btn btn-link text-danger text-decoration-none btn-sm p-0"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-title="Delete comment?"
                        data-message="Are you sure you want to delete this comment?"
                        data-action="{{ route('comment.destroy', $comment->comment_id) }}"
                        data-confirm-label="Delete">
                        Delete
                    </button>
                </div>
                <p class="mb-0">{{ $comment->comment }}</p>
            </div>
        </div>
    @empty
        <p class="text-muted">No comments yet. Be the first to comment!</p>
    @endforelse

    <div class="card mt-4">
        <div class="card-body">
            <form action="{{ route('comment.store', $blog->blog_id) }}" method="POST">
                @csrf
                <div class="mb-3" style="max-width: 280px;">
                    <select name="user_id" class="form-select" required>
                        <option value="" disabled selected>Comment as...</option>
                        @foreach($users as $user)
                            <option value="{{ $user->user_id }}" {{ old('user_id') == $user->user_id ? 'selected' : '' }}>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <textarea name="comment" class="form-control" rows="3" maxlength="1000"
                              placeholder="Isulat ang comment..." required>{{ old('comment') }}</textarea>
                </div>

                <button type="submit" class="btn btn-dark">Post Comment</button>
            </form>
        </div>
    </div>
</div>
@endsection