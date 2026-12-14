@extends('template.main')
@section('title', isset($blog) && $blog->exists ? 'Edit blog' : 'New blog')

@section('content')

@php
    $isEdit = isset($blog) && $blog->exists;
@endphp

<style>
    .eb-page, .eb-page * { box-sizing: border-box; }

    .eb-page {
        max-width: 1100px;
        margin: 0 auto;
        padding: 40px 24px 60px;
        font-size: 15px;
        color: #1a1a1a;
    }
    .eb-page h1 {
        margin: 0 0 28px;
        font-size: 28px;
        font-weight: 600;
    }

    /* Fields */
    .eb-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }
    .eb-field { margin-bottom: 22px; }
    .eb-field label,
    .eb-label {
        display: block;
        margin-bottom: 8px;
        font-size: 13px;
        color: #666;
    }
    .eb-field input[type="text"],
    .eb-field select {
        width: 100%;
        height: 46px;
        border: 1px solid #d9d9d9;
        border-radius: 8px;
        padding: 0 14px;
        font-family: inherit;
        font-size: 14px;
        color: #222;
        background-color: #fff;
        outline: none;
        margin: 0;
    }
    .eb-field input[type="text"]:focus,
    .eb-field select:focus { border-color: #1a1a1a; }
    .eb-field select {
        appearance: none;
        -webkit-appearance: none;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='10' height='6'><path d='M0 0l5 6 5-6z' fill='%23222'/></svg>");
        background-repeat: no-repeat;
        background-position: right 14px center;
        padding-right: 34px;
    }

    /* Tags */
    .eb-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 22px;
    }
    .eb-tags label {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        font-size: 14px;
        color: #222;
        cursor: pointer;
    }
    .eb-tags input[type="checkbox"] {
        width: 18px;
        height: 18px;
        margin: 0;
        accent-color: #1a5fa6;
        cursor: pointer;
    }

    /* Editor */
    .eb-editor {
        border: 1px solid #d9d9d9;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
    }
    .eb-toolbar {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        padding: 10px 12px;
        background: #faf8f4;
        border-bottom: 1px solid #e3e3e3;
    }
    .eb-toolbar button {
        min-width: 34px;
        height: 32px;
        padding: 0 10px;
        border: 1px solid #d9d9d9;
        border-radius: 6px;
        background: #fff;
        font-family: inherit;
        font-size: 13px;
        color: #222;
        cursor: pointer;
    }
    .eb-toolbar button:hover { background: #f1f1f1; }
        .eb-toolbar button.active {
        background: #e8f1fb;
        border-color: #1a5fa6;
        color: #1a5fa6;
}
    .eb-body {
        min-height: 190px;
        padding: 20px 22px;
        font-size: 14px;
        line-height: 1.8;
        outline: none;
    }
    .eb-body p { margin: 0 0 14px; }
    .eb-body ul, .eb-body ol { margin: 0 0 14px; padding-left: 20px; }
    .eb-body h3 { margin: 0 0 14px; font-size: 20px; font-weight: 600; line-height: 1.4; }
    .eb-body blockquote { margin: 0 0 14px; padding-left: 16px; border-left: 3px solid #d9d9d9; color: #555; }

    /* Submit */
    .eb-submit {
        margin-top: 24px;
        background: #1a1a1a;
        color: #fff;
        border: 0;
        border-radius: 8px;
        height: 46px;
        padding: 0 24px;
        font-family: inherit;
        font-size: 15px;
        cursor: pointer;
    }
    .eb-submit:hover { background: #000; }

    @media (max-width: 700px) {
        .eb-row { grid-template-columns: 1fr; gap: 0; }
    }
</style>

<div class="eb-page">

    <h1> {{ $isEdit ? 'Edit blog' : 'New blog'}} </h1>

    <form method="POST" action="{{ $isEdit ? route('blog.update', $blog->blog_id) : route('blog.store') }}" id="ebForm">
        @csrf
        @if($isEdit)
            @method('PUT')
        @endif

        <div class="eb-row">
            <div class="eb-field">
                <label for="author">Author</label>
                <select id="author" name="user_id" required>
                    <option value="" disabled selected>Select author</option>
                    @foreach($users as $user)
                        <option value="{{ $user->user_id }}" {{ old('user_id', $blog->user_id ?? '') == $user->user_id ? 'selected' : '' }}> {{ $user->name }} </option>
                    @endforeach
                </select>
            </div>

            <div class="eb-field">
                <label for="category">Category</label>
                <select id="category" name="category_id">
                    <option value="" disabled selected>Select category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->category_id }}" {{ old('category_id', $blog->category_id ?? '') == $category->category_id ? 'selected' : '' }}> {{ $category->category_name }} </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="eb-field">
            <label for="title">Title</label>
            <input type="text" id="title" name="title" value="{{ old('title', $blog->title ?? '') }}">
        </div>

        <div class="eb-field">
            <label for="description">Description</label>
            <input type="text" id="description" name="description" value="{{ old('description', $blog->description ?? '') }}">
        </div>

        <div class="eb-field">
            <span class="eb-label">Tags</span>
            <div class="eb-tags">
                @foreach($tags as $tag)
                    <label><input type="checkbox" name="tags[]" value="{{ $tag->tag_id }}" {{ in_array($tag->tag_id, old('tags', isset($blog) ? $blog->tags->pluck('tag_id')->toArray() : [])) ? 'checked' : '' }}> {{ $tag->tag_name }}</label>
<div class="container py-3 border">
    <h1>Create Blog</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    @endforeach
            </div>
        </div>

        <div class="eb-field">
            <span class="eb-label">Body</span>
            <div class="eb-editor">
                <div class="eb-toolbar">
                    <button type="button" data-cmd="bold"><b>B</b></button>
                    <button type="button" data-cmd="italic"><i>I</i></button>
                    <button type="button" data-cmd="strikeThrough"><s>S</s></button>
                    <button type="button" data-cmd="link">Link</button>
                    <button type="button" data-cmd="heading">H</button>
                    <button type="button" data-cmd="quote">&ldquo;</button>
                    <button type="button" data-cmd="insertUnorderedList">&bull; List</button>
                    <button type="button" data-cmd="insertOrderedList">1. List</button>
                    <button type="button" data-cmd="undo">&#8630;</button>
                    <button type="button" data-cmd="redo">&#8631;</button>
                </div>
                <div class="eb-body" id="ebBody" contenteditable="true">{!! old('body', $blog->body ?? '') !!}</div>
            </div>
            <input type="hidden" name="body" id="ebBodyInput">
        </div>

        <button type="submit" class="eb-submit"> {{ $isEdit ? 'Save changes' : 'Publish blog' }} </button>
    </form>

</div>

<script>
    (function () {
        var body = document.getElementById('ebBody');
        var input = document.getElementById('ebBodyInput');
        var stateCmds = ['bold', 'italic', 'strikeThrough', 'insertUnorderedList', 'insertOrderedList'];

        function currentNode() {
            var sel = window.getSelection();
            if (!sel.rangeCount || !body.contains(sel.anchorNode)) return null;
            var node = sel.anchorNode;
            if (node.nodeType === 3) node = node.parentNode;
            return node;
        }

        function updateToolbar() {
            var node = currentNode();

            document.querySelectorAll('.eb-toolbar button').forEach(function (btn) {
                var cmd = btn.getAttribute('data-cmd');
                var active = false;

                if (node) {
                    if (stateCmds.indexOf(cmd) !== -1) {
                        active = document.queryCommandState(cmd);
                    } else if (cmd === 'heading') {
                        active = !!node.closest('h3');
                    } else if (cmd === 'quote') {
                        active = !!node.closest('blockquote');
                    } else if (cmd === 'link') {
                        active = !!node.closest('a');
                    }
                }

                btn.classList.toggle('active', active);
            });
        }

        document.querySelectorAll('.eb-toolbar button').forEach(function (btn) {
            // keep the text selection when clicking a toolbar button
            btn.addEventListener('mousedown', function (e) { e.preventDefault(); });

            btn.addEventListener('click', function () {
                var cmd = btn.getAttribute('data-cmd');
                body.focus();

                if (cmd === 'link') {
                    var url = prompt('Enter URL');
                    if (url) document.execCommand('createLink', false, url);

                } else if (cmd === 'heading' || cmd === 'quote') {
                    var tag = cmd === 'heading' ? 'h3' : 'blockquote';
                    var node = currentNode();
                    var current = node ? node.closest(tag) : null;

                    if (current && body.contains(current)) {
                        // revert: replace the h3/blockquote with a plain <p>
                        var p = document.createElement('p');
                        while (current.firstChild) p.appendChild(current.firstChild);
                        current.parentNode.replaceChild(p, current);

                        var range = document.createRange();
                        range.selectNodeContents(p);
                        range.collapse(false);
                        var s = window.getSelection();
                        s.removeAllRanges();
                        s.addRange(range);
                    } else {
                        document.execCommand('formatBlock', false, '<' + tag + '>');
                    }

                } else {
                    document.execCommand(cmd, false, null);
                }

                updateToolbar();
            });
        });

        document.addEventListener('selectionchange', updateToolbar);

        document.getElementById('ebForm').addEventListener('submit', function () {
            input.value = body.innerHTML;
        });
    })();
</script>

@endsection