@extends('varsha.layouts.app')

@section('title', 'Add User | Varsha Fashion')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <h5 class="card-header">Add User</h5>
            <div class="card-body">
                <form method="POST" action="{{ route('varsha.users.store') }}">
                    @csrf
                    <div class="mb-4">
                        <label class="form-label" for="name">Name</label>
                        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="mobile_no">Mobile No</label>
                        <input type="text" class="form-control" id="mobile_no" name="mobile_no" value="{{ old('mobile_no') }}" maxlength="15" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="password">Password</label>
                        <input type="text" class="form-control" id="password" name="password" value="{{ old('password') }}" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label" for="role">Role</label>
                        <select class="form-select" id="role" name="role" required>
                            <option value="">Select role</option>
                            @foreach ($roles as $id => $name)
                                <option value="{{ $id }}" @selected(old('role') == $id)>{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <button type="submit" class="btn btn-primary">Create</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
