@extends('template.main')
@section('title', "Create Blog")

@section('content')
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

    <form class="mb-3" action="{{ route('blog.blogSave') }}" method="POST">
    @csrf
        <div class="mb-3">
            <label for="user_id" class="form-label">Author</label>
            <select class="form-select" id="user_id" name="user_id" required>
                <option value="" selected disabled>Pumili ng Author</option>
                @foreach($users as $user)
                    <option value="{{ $user->user_id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="title" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Input Title" required>
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <input type="text" name="description" class="form-control" id="description" placeholder="Input Description" required>
        </div>

        <div class="mb-3">
            <label for="body" class="form-label">Body</label>
            <textarea class="form-control" name="body" id="body" rows="3" placeholder="Isulat dito ang content ng blog..." required></textarea>
        </div>
        
        <button type="submit" class="btn btn-dark">Publish Blog</button>
    </form>
</div>
@endsection

