@extends('layouts.gate')

@section('title', 'Create User')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm mx-auto"
         style="max-width:650px">

        <div class="card-body p-4">
            <h3 class="mb-4">Create New User</h3>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.users.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="name"
                           value="{{ old('name') }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email"
                           value="{{ old('email') }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Employee ID</label>
                    <input type="text" name="employee_id"
                           value="{{ old('employee_id') }}"
                           class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password"
                           class="form-control"
                           autocomplete="new-password"
                           minlength="8" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation"
                           class="form-control"
                           autocomplete="new-password" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="user"
                            @selected(old('role', 'user') === 'user')>
                            Normal User
                        </option>

                        <option value="admin"
                            @selected(old('role') === 'admin')>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="d-flex flex-wrap gap-2">
                    <button type="submit" class="btn btn-primary">
                        Create User
                    </button>

                    <a href="{{ route('admin.users.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
