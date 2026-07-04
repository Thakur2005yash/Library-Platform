@extends('layouts.app')

@section('title', 'Admin Dashboard')
@section('page-title', 'Admin Dashboard')
@section('page-subtitle', 'System-wide overview and activity monitoring')

@section('content')

{{-- Stats Row --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr);">
    <div class="stat-card">
        <div class="stat-icon navy">👥</div>
        <div class="stat-info">
            <h2>{{ $totalUsers }}</h2>
            <p>Total Users</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon orange">📚</div>
        <div class="stat-info">
            <h2>{{ $totalBooks }}</h2>
            <p>Total Books</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📥</div>
        <div class="stat-info">
            <h2>{{ $totalDownloads }}</h2>
            <p>Total Downloads</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue">📂</div>
        <div class="stat-info">
            <h2>{{ $totalCategories }}</h2>
            <p>Categories</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start;">

    {{-- User Breakdown --}}
    <div class="card">
        <div class="card-header">
            <h3>👥 User Breakdown</h3>
            <a href="{{ route('admin.users') }}" class="btn btn-secondary btn-sm">Manage Users</a>
        </div>
        <div class="card-body">
            {{-- Students --}}
            <div style="margin-bottom:1.2rem;">
                <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
                    <span style="font-weight:600;font-size:.88rem;">🎓 Students</span>
                    <span style="font-weight:700;color:var(--navy);">{{ $students }}</span>
                </div>
                <div style="background:var(--grey-100);border-radius:20px;height:8px;overflow:hidden;">
                    <div style="height:100%;background:var(--orange);border-radius:20px;width:{{ $totalUsers > 0 ? round(($students/$totalUsers)*100) : 0 }}%;transition:width .6s ease;"></div>
                </div>
            </div>
            {{-- Librarians --}}
            <div style="margin-bottom:1.2rem;">
                <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
                    <span style="font-weight:600;font-size:.88rem;">📚 Librarians</span>
                    <span style="font-weight:700;color:var(--navy);">{{ $librarians }}</span>
                </div>
                <div style="background:var(--grey-100);border-radius:20px;height:8px;overflow:hidden;">
                    <div style="height:100%;background:var(--navy);border-radius:20px;width:{{ $totalUsers > 0 ? round(($librarians/$totalUsers)*100) : 0 }}%;transition:width .6s ease;"></div>
                </div>
            </div>
            {{-- Admins --}}
            <div>
                <div style="display:flex;justify-content:space-between;margin-bottom:.4rem;">
                    <span style="font-weight:600;font-size:.88rem;">🛡 Admins</span>
                    <span style="font-weight:700;color:var(--navy);">{{ $admins }}</span>
                </div>
                <div style="background:var(--grey-100);border-radius:20px;height:8px;overflow:hidden;">
                    <div style="height:100%;background:var(--success);border-radius:20px;width:{{ $totalUsers > 0 ? round(($admins/$totalUsers)*100) : 0 }}%;transition:width .6s ease;"></div>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Admin Links --}}
    <div class="card">
        <div class="card-header"><h3>⚡ Admin Actions</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:.8rem;">
            <a href="{{ route('admin.users') }}" class="btn btn-navy btn-block">👥 Manage All Users</a>
            <a href="{{ route('admin.categories') }}" class="btn btn-navy btn-block">📂 Manage Categories</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-block">➕ Add Category</a>
            <a href="{{ route('librarian.books.create') }}" class="btn btn-secondary btn-block">📖 Add Book</a>
            <a href="{{ route('student.search') }}" class="btn btn-secondary btn-block">🔍 Browse Library</a>
        </div>
    </div>

</div>

{{-- Recent Activity --}}
<div class="card" style="margin-top:1.5rem;">
    <div class="card-header">
        <h3>🕐 Recent Download Activity</h3>
    </div>

    @if($recentActivity->count() > 0)
    <div class="table-wrapper" style="box-shadow:none;border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>User</th>
                    <th>Book</th>
                    <th>Category</th>
                    <th>When</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentActivity as $act)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem;">
                            <div style="width:30px;height:30px;background:rgba(244,123,32,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:.8rem;color:var(--orange);">
                                {{ strtoupper(substr($act->user->name ?? '?', 0, 1)) }}
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:.88rem;">{{ $act->user->name ?? 'Deleted User' }}</div>
                                <div style="font-size:.75rem;color:var(--grey-400);">{{ $act->user->email ?? '' }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="max-width:200px;">
                        <div style="font-weight:600;font-size:.88rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $act->book->title ?? 'Deleted Book' }}</div>
                        <div style="font-size:.75rem;color:var(--grey-400);">{{ $act->book->author ?? '' }}</div>
                    </td>
                    <td>
                        @if($act->book && $act->book->category)
                            <span class="badge badge-navy">{{ $act->book->category->name }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem;color:var(--grey-400);">{{ $act->created_at->diffForHumans() }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="card-body">
        <div class="empty-state" style="padding:2rem;">
            <div class="icon">📭</div>
            <p>No download activity yet.</p>
        </div>
    </div>
    @endif
</div>

@endsection
