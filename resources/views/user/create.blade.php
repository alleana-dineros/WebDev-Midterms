@extends('template.main')
@section('title', $user->exists ? 'Edit user' : 'Add user')

@section('content')
<div class ="container border py-2">
    <div class = "row py-2">
        <div class ="col py-2">
           <h1>{{ $user->exists ? 'Edit user' : 'Add user' }}</h1>
        </div>            

    <form action="{{ $user->exists ? route('user.update', $user->user_id) : route('user.save') }}" method="POST">    
    @csrf

    @if($user->exists)
        @method('PUT')
    @endif

        <div class="form-group">
            <div class="mb-4">
                <label for="name" class="form-label">Name</label>
                <input 
                    type="text" 
                    name="name" 
                    id="name" 
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $user->name ?? '') }}"
                    required>
            
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="email" class="form-label">Email address</label>
                <input 
                    type="email" 
                    name="email" 
                    id="email"
                    class="form-control @error('email') is-invalid @enderror"
                    value="{{ old('email', $user->email) }}"                    
                    required
                    placeholder="name@example.com">
                
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="status" class="form-label">Status</label>
                <select 
                    class="form-select @error('status') is-invalid @enderror" 
                    id="status" 
                    name="status_id">
                        <option value="">No status</option>
                        @foreach($statuses as $status)
                            <option
                                value="{{ $status->id }}"
                                {{ old('status_id', $user->status_id) == $status->id ? 'selected' : '' }}>
                            {{ $status->display_name }}
                            </option>
                        @endforeach
                </select>

                @error('status_id')
                <div class="invalid-feedback"> {{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex align-items-center gap-3 mt-2">
                <button type="submit" class="btn btn-dark">
                    {{ $user->exists ? 'Save changes' : 'Save user' }}
                </button>

                <a href="{{ route('user.list') }}" class="text-secondary text-decoration-none">
                    Cancel
                </a>
            </div>       
        </div>
    </form>
</div>
@endsection