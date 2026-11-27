@extends('layouts.gate')

@section('title', 'Manage Users')

@section('content')
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between
                align-items-center gap-2 mb-4">
        <h3>Manage Users</h3>

        <div class="d-flex gap-2">
            <a href="{{ route('dashboard') }}"
               class="btn btn-outline-secondary">
                Dashboard
            </a>

            <a href="{{ route('admin.users.create') }}"
               class="btn btn-primary">
                + Create User
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Employee ID</th>
                        <th>Role</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->employee_id }}</td>
                            <td>{{ ucfirst($user->role) }}</td>
                            <td>
                                {{ $user->is_active ? 'Active' : 'Inactive' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                No users found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $users->links() }}
    </div>
</div>
@endsection
