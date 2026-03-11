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
                                    <form method="POST" action="{{ route('varsha.modules.users.delete', ['module' => $moduleKey, 'userId' => $user->u_id]) }}" onsubmit="return confirm('Delete this user and all related records?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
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
