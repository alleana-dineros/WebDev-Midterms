@extends('template.main')
@section('title', "User Lists")

@section('content')
<div class = "container py-3 border">
    <div class = "row py-2">
        <div class ="col py-2">
            <h1>Users</h1>
        </div>        

        <div class ="col py-2 text-end">
            <a href="{{ route('user.create')}}" class="btn btn-dark">Add User</a>
        </div> 
    </div>

    @if (session('success'))
        <div class="alert bg-success-subtle py-3 text-success"><strong> {{ session('success') }} </strong></div>
    @endif

    <form class="align-items-center mb-3" action="{{ route('user.list') }}" method="GET">
        <div class="row g-3 py-2">
            <div class="col-sm-7">
                <input
                    type="text"
                    name="q"
                    id="searchbar"
                    class="form-control"
                    placeholder="Search name or email"
                    value="{{ request('q') }}"
                >
            </div>
            
            <div class="col-sm-3 gap-2">
                <select class="form-select" id="status" name="status_id">
                    <option value="">All statuses</option>
                    <option value="no_status"
                            {{ $statusId == 'no_status' ? 'selected' : '' }}>
                            No Status
                    </option>

                    @foreach($statuses as $status)
                        <option
                            value="{{ $status->id }}"
                            {{ $statusId == $status->id ? 'selected' : '' }}
                        >
                            {{ $status->display_name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-1">
                <button type="submit" class="btn btn-dark px-3 w-100">Filter</button>
            </div>
            <div class="col-sm-1">
               <!-- <button type="reset" onclick="window.location.href= '{{ route('user.list') }}'" class="btn text-secondary text-decoration-none px-2 w-50" >Reset</button> -->

               <a href="{{ route('user.list') }}" class="reset-btn text-secondary text-center px-3 text-decoration-none">Reset</a> 
            </div>
        </div>    
    </form>
    
    <div class = "container py-2">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Name</th>
                    <th scope="col">Email</th>
                    <th scope="col">Status</th>
                    <th scope="col">Blogs</th>
                    <th class="text-end"></th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $user)
                <tr>
                    <td>{{ $user -> name}}</td>
                    <td>{{ $user -> email}}</td>
                    <td>
                        <x-status-badge :status="$user->status" />            
                    </td>
                    <td>
                        @include('components.blog-badge', ['count' => $user->blogs_count])
                    </td>
                    <td class ="text-end">
                        <div class="d-inline-flex align-items-center gap-3">
                            <form action="{{ route('user.update', $user->user_id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            </form>
                                <a href="{{ route('user.edit', $user->user_id) }}" class="text-primary text-decoration-none">
                                    Edit
                                </a>

                            <form
                                action="{{ route('user.delete', $user->user_id) }}"
                                method="POST"
                            >
                            @csrf
                            @method('DELETE')                            
                                <button type="submit" class="btn btn-link text-danger text-decoration-none p-0 align-baseline">
                                    Delete
                                </button>
                        </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="py-6 px-4 text-center">No users found</td>
                    <td></td>
                </tr>
            @endforelse
            </tbody>
        </table>
    
    <div class="mt-3">
        {{ $users->withQueryString()->links() }}
    </div>
    
    </div>
</div>
@endsection