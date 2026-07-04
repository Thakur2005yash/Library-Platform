@extends('layouts.app')

@section('title', 'Manage Users')
@section('page-title', 'Manage Users')
@section('page-subtitle', 'View, edit roles and manage system users')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>👥 All Users</h3>
        <form action="{{ route('admin.users') }}" method="GET" style="display:flex;gap:.5rem;">
            <input type="text" name="search" value="{{ $search }}" class="form-control"
                   placeholder="Search by name or email…" style="width:240px;">
            <button type="submit" class="btn btn-primary btn-sm">🔍</button>
            @if($search)
                <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">✕ Clear</a>
            @endif
        </form>
    </div>

    @if($users->count() > 0)
    <div class="table-wrapper" style="box-shadow:none;border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $user)
                <tr>
                    <td style="color:var(--grey-400);font-size:.82rem;">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem;">
                            <div style="width:34px;height:34px;background:{{ $user->isAdmin() ? 'rgba(39,174,96,.15)' : ($user->isLibrarian() ? 'rgba(13,33,55,.1)' : 'rgba(244,123,32,.1)') }};border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.85rem;color:{{ $user->isAdmin() ? 'var(--success)' : ($user->isLibrarian() ? 'var(--navy)' : 'var(--orange)') }};">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <span style="font-weight:600;">{{ $user->name }}</span>
                            @if($user->id === auth()->id())
                                <span class="badge badge-blue" style="font-size:.7rem;">You</span>
                            @endif
                        </div>
                    </td>
                    <td style="color:var(--grey-600);font-size:.88rem;">{{ $user->email }}</td>
                    <td>
                        @if($user->isAdmin())
                            <span class="badge badge-green">🛡 Admin</span>
                        @elseif($user->isLibrarian())
                            <span class="badge badge-navy">📚 Librarian</span>
                        @else
                            <span class="badge badge-orange">🎓 Student</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem;color:var(--grey-400);">{{ $user->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:.4rem;">
                            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-navy btn-sm">✏️ Edit</a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                  onsubmit="return confirm('Delete user {{ addslashes($user->name) }}? This cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <div class="pagination-wrapper">
            {{ $users->links('partials.pagination') }}
        </div>
    </div>

    @else
    <div class="card-body">
        <div class="empty-state">
            <div class="icon">👤</div>
            <h3>No users found</h3>
            @if($search)
                <p>No users match "<strong>{{ $search }}</strong>".</p>
                <a href="{{ route('admin.users') }}" class="btn btn-secondary">Clear Search</a>
            @else
                <p>No registered users yet.</p>
            @endif
        </div>
    </div>
    @endif
</div>

@endsection
