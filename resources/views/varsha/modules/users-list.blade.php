@extends('varsha.layouts.app')

@section('title', $moduleConfig['label'].' | Varsha Fashion')

@section('content')
<div class="card">
    <h5 class="card-header">{{ $moduleConfig['label'] }}</h5>
    <div class="card-body">
        @if ($users->isEmpty())
            <p class="mb-0">No users found.</p>
        @else
            <div class="table-responsive text-nowrap">
                <table class="table table-bordered">
                    <thead>
                    <tr>

                        <th>Name</th>
                        <th>Mobile No</th>
                        <th>Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach ($users as $user)
                        <tr>

                            <td>{{ $user->name }}</td>
                            <td>
                                {{ $user->mobile_no }}
                                <a href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $user->mobile_no) }}?text=Hello%20{{ urlencode($user->name) }},%20regarding%20Varsha%20Fashion..." target="_blank" class="ms-1 text-success">
                                    <i class="bx bxl-whatsapp fw-bold"></i>
                                </a>
                            </td>
                            <td class="d-flex gap-2">
                                <a class="btn btn-sm btn-primary" href="{{ route('varsha.modules.records', ['module' => $moduleKey, 'userId' => $user->u_id]) }}">View / Add</a>

                                @if ($isAdmin)
                                    <button type="button" class="btn btn-sm btn-outline-warning" data-bs-toggle="modal" data-bs-target="#changePasswordModal{{ $user->u_id }}">
                                        Change Password
                                    </button>

                                    <form method="POST" action="{{ route('varsha.modules.users.delete', ['module' => $moduleKey, 'userId' => $user->u_id]) }}" onsubmit="return confirm('Delete this user and all related records?');" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>

                                    <!-- Change Password Modal -->
                                    <div class="modal fade" id="changePasswordModal{{ $user->u_id }}" tabindex="-1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-centered" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="modalCenterTitle">Change Password for {{ $user->name }}</h5>
                                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                </div>
                                                <form method="POST" action="{{ route('varsha.modules.users.password', ['module' => $moduleKey, 'userId' => $user->u_id]) }}">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="modal-body text-start">
                                                        <div class="row">
                                                            <div class="col-12 mb-3">
                                                                <label for="password_{{ $user->u_id }}" class="form-label">New Password</label>
                                                                <input type="text" id="password_{{ $user->u_id }}" name="password" class="form-control" placeholder="Enter new password" required minlength="3">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                                                        <button type="submit" class="btn btn-warning">Update Password</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- /Change Password Modal -->
                                @endif
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
