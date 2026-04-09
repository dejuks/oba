@extends('layouts.app')

@section('title', 'Role Management')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h1 class="h2 fw-bold">Role Management</h1>
            <p class="text-muted">Manage system roles and permissions</p>
        </div>
        <div class="col-auto">
            @can('roles.create')
            <a href="{{ route('roles.create') }}" class="btn btn-primary">
                <i class="fas fa-plus me-2"></i>Add New Role
            </a>
            @endcan
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>ID</th>
                        <th>Role Name</th>
                        <th>Display Name</th>
                        <th>Permissions</th>
                        <th>Users Count</th>
                        <th>Created</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($roles as $role)
                    <tr>
                        <td>{{ $role->id }}</td>
                        <td>
                            <code>{{ $role->name }}</code>
                            @if($role->name === 'super-admin')
                                <span class="badge bg-danger ms-2">System</span>
                            @endif
                        </td>
                        <td>{{ $role->display_name }}</td>
                        <td>
                            <span class="badge bg-info">
                                {{ is_array($role->permissions) ? count($role->permissions) : 0 }} permissions
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-secondary">{{ $role->users_count }} users</span>
                        </td>
                        <td>{{ $role->created_at->format('M d, Y') }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @can('roles.edit')
                                <a href="{{ route('roles.edit', $role) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endcan
                                @can('roles.delete')
                                @if($role->name !== 'super-admin' && $role->users_count === 0)
                                <form action="{{ route('roles.destroy', $role) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" 
                                            onclick="return confirm('Delete this role?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                @endif
                                @endcan
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection