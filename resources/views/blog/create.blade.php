@extends('template.main')
@section('title', "Create Blog")

@section('content')
<div class = "container py-3 border">
    <h1>Create Blog</h1>

    <form class="mb-3" action= "{{ route('blog.blogSave') }}" method="POST">
    @csrf
        <div class="mb-3">
            <label for="AuthorChoose" class="form-label">Author</label>
            <select class="form-select" id="author_id" name="author_id">
                <option selected disabled>Pumili ng Author</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user -> name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="TitleInput" class="form-label">Title</label>
            <input type="text" name="title" class="form-control" id="title" placeholder="Input Title">
        </div>

        <div class="mb-3">
            <label for="DescriptionInput" class="form-label">Description</label>
            <input type="text" name="desc" class="form-control" id="desc" placeholder="Input Desription">
        </div>

        <div class="mb-3">
            <label for="BodyInput" class="form-label">Body</label>
            <textarea class="form-control" name="body" id="body" rows="3" placeholder="Isulat dito ang content ng blog..."></textarea>
        </div>
        
        <button type="submit" class="btn btn-dark">Publish Blog</button>
    </form>
</div>
@endsection

