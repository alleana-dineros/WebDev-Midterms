@extends('template.main')
@section('title', "Blogs")

@section('content')

<style>
    .bl-page,
    .bl-page * {
        box-sizing: border-box;
    }

    .bl-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 24px 60px;
        font-size: 15px;
        color: #1a1a1a;
    }

    /* Header */
    .bl-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 24px;
    }

    .bl-header h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 600;
    }

    /* Buttons */
    .bl-btn {
        display: inline-block;
        background: #1a1a1a;
        color: #fff;
        border: 0;
        border-radius: 8px;
        padding: 0 22px;
        height: 44px;
        line-height: 44px;
        font-size: 15px;
        font-family: inherit;
        cursor: pointer;
        text-decoration: none;
        white-space: nowrap;
    }

    .bl-btn:hover {
        background: #000;
        color: #fff;
    }

    /* Filter bar */
    .bl-filters {
        display: flex;
        gap: 14px;
        margin-bottom: 32px;
    }

    .bl-search {
        position: relative;
        flex: 1;
    }

    .bl-search svg {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        width: 16px;
        height: 16px;
        color: #888;
        pointer-events: none;
    }

    .bl-filters input[type="text"],
    .bl-filters select {
        width: 100%;
        height: 44px;
        border: 1px solid #d9d9d9;
        border-radius: 8px;
        padding: 0 14px;
        font-family: inherit;
        font-size: 14px;
        color: #333;
        background-color: #fff;
        outline: none;
        margin: 0;
    }

    .bl-filters input[type="text"] {
        padding-left: 40px;
    }

    .bl-filters input::placeholder {
        color: #9a9a9a;
    }

    .bl-filters input:focus,
    .bl-filters select:focus {
        border-color: #1a1a1a;
    }

    .bl-filters select {
        width: 230px;
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='6'><path d='M0 0l5 6 5-6z' fill='%23222'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 34px;
    }

    /* Cards */
    .bl-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 24px;
    }

    .bl-card {
        display: flex;
        flex-direction: column;
        border: 1px solid #e3e3e3;
        border-radius: 12px;
        padding: 22px 24px 18px;
        background: #fff;
        min-height: 200px;
    }

    .bl-tag {
        align-self: flex-start;
        font-size: 12px;
        line-height: 1;
        padding: 6px 10px;
        border-radius: 5px;
        background: #ebe8fa;
        color: #4a3f9f;
        margin-bottom: 14px;

        .bl-tag-0 { background: #ebe8fa; color: #4a3f9f; } /* purple */
        .bl-tag-1 { background: #e1f3e8; color: #1f7a45; } /* green  */
        .bl-tag-2 { background: #fdebd8; color: #a15a0c; } /* orange */
        .bl-tag-3 { background: #e0eefb; color: #1f5f9e; } /* blue   */
        .bl-tag-4 { background: #fbe3e6; color: #a8323f; } /* red    */
    }

    .bl-card h3 {
        margin: 0 0 8px;
        font-size: 18px;
        font-weight: 600;
        line-height: 1.3;
    }

    .bl-card p {
        margin: 0;
        font-size: 14px;
        line-height: 1.5;
        color: #666;
        flex: 1;
    }

    .bl-foot {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        border-top: 1px solid #ececec;
        margin-top: 18px;
        padding-top: 14px;
        font-size: 13px;
        color: #555;
    }

    .bl-foot .bl-meta {
        white-space: nowrap;
    }

    .bl-actions {
        display: flex;
        gap: 16px;
        white-space: nowrap;
    }

    .bl-actions a,
    .bl-actions button {
        font-size: 14px;
        text-decoration: none;
        background: none;
        border: 0;
        padding: 0;
        font-family: inherit;
        cursor: pointer;
    }

    .bl-actions .bl-edit {
        color: #2a6db0;
    }

    .bl-actions .bl-delete {
        color: #c9423b;
    }

    .bl-actions a:hover,
    .bl-actions button:hover {
        text-decoration: underline;
    }

    /* Pagination */
    .bl-pages {
        display: flex;
        gap: 8px;
        margin-top: 32px;
    }

    .bl-pages a {
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        font-size: 14px;
        color: #333;
        text-decoration: none;
        background: #fff;
    }

    .bl-pages a.bl-active {
        background: #1a1a1a;
        border-color: #1a1a1a;
        color: #fff;
    }

    .bl-pages a:hover:not(.bl-active) {
        background: #f4f4f4;
    }

    .bl-pages span {
        min-width: 34px;
        height: 34px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #ececec;
        border-radius: 6px;
        font-size: 14px;
        color: #bbb;
        background: #fafafa;
    }

    @media (max-width: 900px) {
        .bl-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 600px) {
        .bl-grid {
            grid-template-columns: 1fr;
        }

        .bl-filters {
            flex-wrap: wrap;
        }

        .bl-filters select {
            width: 100%;
        }
    }

    .bl-card h3 a {
        color: inherit;
        text-decoration: none;
    }

    .bl-card h3 a:hover {
        text-decoration: underline;
    }
</style>

<div class="bl-page">

    <div class="bl-header">
        <h1>Blogs</h1>
        <a href="{{ route('blog.create')}}" class="bl-btn">New blog</a>
    </div>

    <form class="bl-filters" method="GET" action="{{ route('blog.list') }}">
        <div class="bl-search">
            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round">
                <circle cx="6.5" cy="6.5" r="4.5" />
                <path d="M10 10l4 4" />
            </svg>
            <input type="text" name="q" placeholder="Search title" value="{{ request('q') }}">
        </div>

        <select name="author">
            <option value="">All authors</option>
            @foreach($users as $user)
            <option value="{{ $user->user_id }}" {{ request('author') == $user->user_id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
        </select>

        <select name="category">
            <option value="">All categories</option>
            @foreach($categories as $category)
            <option value="{{ $category->category_id }}" {{ request('category') == $category->category_id ? 'selected' : '' }}>{{ $category->category_name }}</option>
            @endforeach
        </select>

        <button type="submit" class="bl-btn">Filter</button>
    </form>

    <div class="bl-grid">
        @foreach($blogs as $blog)
        <div class="bl-card">
            @php
            $category = $blog->category;
            $showTag = $category && $category->category_name !== 'No Category';
            @endphp

            @if($showTag)
            <span class="bl-tag bl-tag-{{ $category->category_id % 5 }}">
                {{ $category->category_name }}
            </span>
            @endif
            <h3><a href="{{ route('blog.show', $blog->blog_id) }}">{{ $blog->title }}</a></h3>
            <p> {{ $blog->description }} </p>
            <div class="bl-foot">
                <span class="bl-meta"> {{$blog->user->name ?? 'Unknown' }} · {{$blog->created_at->format('M d')}} </span>
                <span class="bl-actions">
                    <a href="{{ route('blog.edit', $blog->blog_id) }}" class="bl-edit">Edit</a>
                    <button type="button"
                        class="bl-delete"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-title="Delete blog?"
                        data-message="&quot;{{ $blog->title }}&quot; will be moved to Trash, and can be restored."
                        data-action="{{ route('blog.destroy', $blog->blog_id) }}"
                        data-confirm-label="Delete">
                        Delete
                    </button>
                </span>
            </div>
        </div>
        @endforeach
    </div>

    <div class="bl-pages">
        @if($blogs->onFirstPage())
        <span>‹</span>
        @else
        <a href="{{ $blogs->previousPageUrl() }}">‹</a>
        @endif

        @foreach($blogs->getUrlRange(1, $blogs->lastPage()) as $page => $url)
        <a href="{{ $url }}" class="{{ $page == $blogs->currentPage() ? 'bl-active' : '' }}">{{ $page }}</a>
        @endforeach

        @if($blogs->hasMorePages())
        <a href="{{ $blogs->nextPageUrl() }}">›</a>
        @else
        <span>›</span>
        @endif
    </div>

</div>

@endsection