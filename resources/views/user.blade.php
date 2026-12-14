@extends('template.main')
@section('title', "Users")

@section('content')
<div class = "container py-3 border">
    <h1>Users</h1>
    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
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

    <form class ="mb-3" action = "{{ route('user.userSave')}}" method="POST">
    @csrf
        <div class="row g-3 py-2 align-items-end">
            <div class="col">
                <label for="name" class="form-label">Name</label>
                <input type="text" name="name" class="form-control" id="name" placeholder="Full Legal Name">
            </div>
            
            <div class="col">
                <label for="email" class="form-label">Email</label>
                <input type="text" name="email" class="form-control" id="email" placeholder="name@gmail.com">
            </div>
            
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-dark">Save User</button>
            </div>    
        </div>
    </form>

    <div class = "container py-2">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Blogs</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user -> name}}</td>
                    <td>{{ $user -> email}}</td>
                    <td>{{ $user -> blogs_count}}</td>
                     <td>
                        <button type="button"
                            class="btn btn-link text-danger text-decoration-none p-0"
                            data-bs-toggle="modal"
                            data-bs-target="#deleteConfirmModal"
                            data-title="Delete user?"
                            data-message="{{ $user->name }} will be moved to Trash, and can be restored."
                            data-action="{{ route('user.destroy', $user->user_id) }}"
                            data-confirm-label="Delete">
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-muted">No users found.</td>
                </tr>

            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection