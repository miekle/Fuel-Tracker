@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4">Add New User</h2>

    <form action="{{ route('users.store') }}" method="POST" id="userForm">
        @csrf

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="first_name" class="form-label">First Name</label>
                <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
            </div>
            <div class="col-md-6">
                <label for="last_name" class="form-label">Last Name</label>
                <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>
            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <label for="password" class="form-label">Password</label>
                <input id="password" type="password" name="password" class="form-control" required minlength="6">
            </div>
            <div class="col-md-6">
                <label for="password_confirmation" class="form-label">Confirm Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="6">
            </div>
        </div>

        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select id="role" name="role" class="form-select" required>
                <option value="" disabled selected>Select role</option>
                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="accountant" {{ old('role') == 'accountant' ? 'selected' : '' }}>Accountant</option>
                <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                <option value="motorpool" {{ old('role') == 'motorpool' ? 'selected' : '' }}>Motorpool</option>
            </select>
        </div>

        <div class="mb-4" id="department-container">
            <label for="assigned_department_id" class="form-label">Assigned Department (for Staff)</label>
            <select id="assigned_department_id" name="assigned_department_id" class="form-select">
                <option value="">— None —</option>
                @foreach($departments as $department)
                    <option value="{{ $department->id }}" {{ old('assigned_department_id') == $department->id ? 'selected' : '' }}>
                        {{ $department->department_code }} - {{ $department->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Create User</button>
        <a href="{{ route('users.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('role');
        const deptContainer = document.getElementById('department-container');
        const deptSelect = document.getElementById('assigned_department_id');
        const form = document.getElementById('userForm');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('password_confirmation');

        function toggleDeptRequired() {
            if (roleSelect.value === 'staff') { 
                // ✅ only staff requires department
                deptContainer.style.display = 'block';
                deptSelect.setAttribute('required', 'required');
            } else {
                deptContainer.style.display = 'block'; // keep visible for Admin/Accountant
                deptSelect.removeAttribute('required'); // not required
            }

            if (roleSelect.value === 'motorpool') {
                // hide completely for motorpool
                deptContainer.style.display = 'none';
                deptSelect.removeAttribute('required');
                deptSelect.value = '';
            }
        }

        roleSelect.addEventListener('change', toggleDeptRequired);
        toggleDeptRequired();

        form.addEventListener('submit', function (e) {
            if (password.value !== confirmPassword.value) {
                confirmPassword.setCustomValidity("Passwords do not match");
                confirmPassword.reportValidity();
                e.preventDefault();
            } else {
                confirmPassword.setCustomValidity("");
            }
        });
    });
</script>
@endsection
