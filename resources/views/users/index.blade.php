@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Users</h2>
    @role('admin')
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Add User</a>
    @endrole

    <table class="table table-striped table-hover">
        <thead class="table-light">
            <tr>
                <th>Full Name</th>
                <th>Email</th>
                <th>Role</th>
                <th>Assigned Department</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr>
                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                <td>{{ $user->email }}</td>
                <td>{{ $user->getRoleNames()->first() }}</td>
                <td>
                    @if($user->department)
                        {{ $user->department->department_code }} - {{ $user->department->name }}
                    @else
                        <span class="text-danger">No Department</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
