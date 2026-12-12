@extends('template.main')
@section('title', "Blogs")

@section('content')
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
            <td>{{ $blog -> title}}</td>
            <td>{{ $blog -> description}}</td>
            <td>{{ $blog -> user-> name }}</td>    
            <td>{{ $blog -> created_at->format('M, j, Y')}}</td>
        </tr>
        @empty

        @endforelse
    </tbody>
</table>
@endsection

