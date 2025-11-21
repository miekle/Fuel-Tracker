@extends('layouts.app')

@section('content')
<style>
    body {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef, #dee2e6);
        min-height: 100vh;
        background-attachment: fixed;
    }
    .page-title {
        font-weight: 700;
        font-size: 1.6rem;
        color: #333;
    }
    .card {
        border-radius: 14px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.08);
        border: none;
        background: #fff;
    }
    .btn {
        border-radius: 8px;
        font-weight: 500;
        transition: all 0.2s ease;
    }
    .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.12);
    }
    .form-control, .form-select {
        border-radius: 8px;
    }
    .alert {
        border-radius: 10px;
        box-shadow: 0 3px 8px rgba(0,0,0,0.1);
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="page-title">Add New User</h2>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>⚠️ Please fix the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card p-4">
        <form action="{{ route('users.store') }}" method="POST" id="userForm">
            @csrf

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Password</label>
                    <input id="password" type="password" name="password" class="form-control" required minlength="6">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Confirm Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="6">
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>
                <select id="role" name="role" class="form-select" required>
                    <option value="" disabled selected>Select role</option>
                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                    <option value="accountant" {{ old('role') == 'accountant' ? 'selected' : '' }}>Accountant</option>
                    <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
                    <option value="motorpool" {{ old('role') == 'motorpool' ? 'selected' : '' }}>Motorpool</option>
                </select>
            </div>

            <div class="mb-4" id="department-container">
                <label class="form-label d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <span>Assigned Department (for Staff)</span>
                    <button type="button" class="btn btn-link p-0" id="quickAddDepartmentBtn">
                        None found? <span class="fw-semibold">➕ Create Department</span>
                    </button>
                </label>
                <select id="assigned_department_id" name="assigned_department_id" class="form-select">
                    <option value="">— None —</option>
                    @foreach($departments as $department)
                        <option value="{{ $department->id }}" {{ old('assigned_department_id') == $department->id ? 'selected' : '' }}>
                            {{ $department->department_code }} - {{ $department->name }}
                        </option>
                    @endforeach
                </select>
                <div class="alert alert-success mt-2 d-none" id="quickAddDepartmentSuccess"></div>
            </div>

            <div class="d-flex justify-content-end gap-2">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                    <i class="bi bi-x-lg"></i> Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Create User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Quick Add Department Modal -->
<div class="modal fade" id="quickAddDepartmentModal" tabindex="-1" aria-labelledby="quickAddDepartmentModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="quickAddDepartmentModalLabel">Create Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-danger d-none" id="quickAddDepartmentErrors"></div>
                <form id="quickAddDepartmentForm">
                    <div class="mb-3">
                        <label class="form-label">Department Name</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Department Head (optional)</label>
                        <input type="text" name="department_head_name" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Admin Name (optional)</label>
                        <input type="text" name="admin_name" class="form-control">
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary">Save Department</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role');
    const deptContainer = document.getElementById('department-container');
    const deptSelect = document.getElementById('assigned_department_id');
    const form = document.getElementById('userForm');
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('password_confirmation');
    const quickAddBtn = document.getElementById('quickAddDepartmentBtn');
    const quickAddModalEl = document.getElementById('quickAddDepartmentModal');
    const quickAddForm = document.getElementById('quickAddDepartmentForm');
    const quickAddErrors = document.getElementById('quickAddDepartmentErrors');
    const quickAddSuccess = document.getElementById('quickAddDepartmentSuccess');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    function toggleDeptRequired() {
        if (roleSelect.value === 'staff') { 
            deptContainer.style.display = 'block';
            deptSelect.setAttribute('required', 'required');
        } else {
            deptContainer.style.display = 'block';
            deptSelect.removeAttribute('required');
        }

        if (roleSelect.value === 'motorpool') {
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

    if (quickAddBtn && quickAddModalEl && quickAddForm) {
        const quickAddModal = new bootstrap.Modal(quickAddModalEl);

        quickAddBtn.addEventListener('click', () => {
            quickAddForm.reset();
            quickAddErrors.classList.add('d-none');
            quickAddErrors.textContent = '';
            quickAddSuccess.classList.add('d-none');
            quickAddSuccess.textContent = '';
            quickAddModal.show();
        });

        quickAddForm.addEventListener('submit', async (event) => {
            event.preventDefault();
            quickAddErrors.classList.add('d-none');
            quickAddErrors.textContent = '';

            const formData = new FormData(quickAddForm);

            try {
                const response = await fetch('{{ route('departments.store') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json',
                    },
                    body: formData,
                });

                const data = await response.json();

                if (!response.ok) {
                    const messages = data.errors
                        ? Object.values(data.errors).flat().join(' ')
                        : (data.message || 'Unable to create department.');
                    quickAddErrors.textContent = messages;
                    quickAddErrors.classList.remove('d-none');
                    return;
                }

                const option = document.createElement('option');
                option.value = data.id;
                option.textContent = `${data.department_code} - ${data.name}`;
                deptSelect.appendChild(option);
                deptSelect.value = data.id;
                quickAddModal.hide();
                quickAddSuccess.textContent = `Department "${data.name}" added.`;
                quickAddSuccess.classList.remove('d-none');
                toggleDeptRequired();
            } catch (error) {
                quickAddErrors.textContent = 'Something went wrong. Please try again.';
                quickAddErrors.classList.remove('d-none');
            }
        });
    }
});
</script>

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
@endsection
