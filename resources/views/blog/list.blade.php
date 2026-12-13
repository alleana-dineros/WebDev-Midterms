@extends('template.main')
@section('title', "Blogs")

@section('content')

<div class="container py-3">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (request('tag'))
        <div class="mb-3">
            <span class="text-muted">Filtered by tag:</span>
            <span class="badge bg-info-subtle text-info-emphasis">{{ request('tag') }}</span>
            <a href="{{ route('blog.list') }}" class="small ms-2">Clear filter</a>
        </div>
    @endif

    <table class="table">
        <thead>
            <tr>
                <th scope="col">Title</th>
                <th scope="col">Description</th>
                <th scope="col">Author</th>
                <th scope="col">Created</th>
            </tr>
        </thead>
        <tbody>
            @forelse($blogs as $blog)
            <tr>
                <td><a href="{{ route('blog.show', $blog->blog_id) }}">{{ $blog->title }}</a></td>
                <td>{{ $blog -> description}}</td>
                <td>{{ $blog -> user?-> name ?? 'Unknown' }}</td>    
                <td>{{ $blog -> created_at->format('M, j, Y')}}</td>
                <td>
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
                </td>
            
            </tr>
            @empty

            <tr>
                <td colspan="5" class="text-muted">No blogs yet.</td>
            </tr>

            @endforelse
        </tbody>
    </table>
</div>
@endsection

