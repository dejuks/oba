@extends('layouts.app')

@section('title', 'Create Role')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0 fw-bold">Create New Role</h4>
                        <a href="{{ route('roles.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left me-1"></i>Back
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('roles.store') }}">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">Role Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" 
                                   placeholder="e.g., editor, manager" required>
                            <small class="text-muted">Use lowercase with hyphens (e.g., 'hr-manager')</small>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="display_name" class="form-label">Display Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                                   id="display_name" name="display_name" value="{{ old('display_name') }}" 
                                   placeholder="e.g., HR Manager" required>
                            @error('display_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Permissions</label>
                            <div class="row">
                                @php
                                    $groupedPermissions = [];
                                    foreach($commonPermissions as $key => $label) {
                                        $group = explode('.', $key)[0];
                                        $groupedPermissions[$group][$key] = $label;
                                    }
                                @endphp
                                
                                @foreach($groupedPermissions as $group => $permissions)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <strong>{{ ucfirst($group) }}</strong>
                                        </div>
                                        <div class="card-body">
                                            <div class="form-check mb-2">
                                                <input type="checkbox" class="form-check-input select-group" 
                                                       data-group="{{ $group }}">
                                                <label class="form-check-label fw-bold">Select All {{ ucfirst($group) }}</label>
                                            </div>
                                            <hr>
                                            @foreach($permissions as $key => $label)
                                            <div class="form-check">
                                                <input type="checkbox" class="form-check-input permission-checkbox" 
                                                       name="permissions[]" value="{{ $key }}" 
                                                       id="perm_{{ $key }}" data-group="{{ $group }}">
                                                <label class="form-check-label" for="perm_{{ $key }}">
                                                    {{ $label }}
                                                </label>
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                        </div>
                        
                        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                            <button type="reset" class="btn btn-secondary me-md-2">Reset</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Role
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    // Select all permissions in a group
    document.querySelectorAll('.select-group').forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const group = this.dataset.group;
            const groupCheckboxes = document.querySelectorAll(`.permission-checkbox[data-group="${group}"]`);
            groupCheckboxes.forEach(cb => cb.checked = this.checked);
        });
    });
</script>
@endpush
@endsection