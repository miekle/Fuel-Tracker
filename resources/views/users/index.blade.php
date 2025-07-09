@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Users</h2>
    @role('admin')
    <a href="{{ route('users.create') }}" class="btn btn-primary mb-3">Add User</a>
    @endrole

    <table class="table table-bordered">
        <thead>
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
                    {{ optional($user->department)->department_code }} -
                    {{ optional($user->department)->name }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
