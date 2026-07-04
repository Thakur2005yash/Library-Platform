@extends('layouts.app')

@section('title', 'Edit User')
@section('page-title', 'Edit User')
@section('page-subtitle', 'Update user role and details')

@section('content')

<div style="max-width:520px;">
    <div class="card">
        <div class="card-header">
            <h3>✏️ Edit: {{ $user->name }}</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">← Back</a>
        </div>
        <div class="card-body">

            {{-- User Info Summary --}}
            <div style="display:flex;align-items:center;gap:1rem;background:var(--off-white);padding:1rem;border-radius:var(--radius-sm);margin-bottom:1.5rem;">
                <div style="width:50px;height:50px;background:var(--navy);border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:1.3rem;font-weight:700;color:var(--white);">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div>
                    <div style="font-weight:700;color:var(--navy);">{{ $user->name }}</div>
                    <div style="font-size:.85rem;color:var(--grey-400);">{{ $user->email }}</div>
                    <div style="font-size:.78rem;color:var(--grey-400);">Joined {{ $user->created_at->format('M d, Y') }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.users.update', $user) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Full Name</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="role">User Role</label>
                    <select id="role" name="role" class="form-control" required>
                        <option value="student"    {{ old('role', $user->role) === 'student'   ? 'selected' : '' }}>🎓 Student</option>
                        <option value="librarian"  {{ old('role', $user->role) === 'librarian' ? 'selected' : '' }}>📚 Librarian</option>
                        <option value="admin"      {{ old('role', $user->role) === 'admin'     ? 'selected' : '' }}>🛡 Admin</option>
                    </select>
                    @error('role')<div class="form-error">{{ $message }}</div>@enderror
                    <div class="form-hint">
                        Students can search & download · Librarians can add/manage books · Admins have full access
                    </div>
                </div>

                <div style="display:flex;gap:.8rem;margin-top:.5rem;">
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                    <a href="{{ route('admin.users') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
