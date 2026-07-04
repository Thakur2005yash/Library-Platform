@extends('layouts.app')

@section('title', 'Librarian Dashboard')
@section('page-title', 'Librarian Dashboard')
@section('page-subtitle', 'Manage your library resources')

@section('content')

{{-- Stats --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange">📚</div>
        <div class="stat-info">
            <h2>{{ $myBooks }}</h2>
            <p>My Uploaded Books</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon navy">🗂</div>
        <div class="stat-info">
            <h2>{{ $totalBooks }}</h2>
            <p>Total Library Books</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📥</div>
        <div class="stat-info">
            <h2>{{ $totalDownloads }}</h2>
            <p>Total Downloads</p>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.5rem;align-items:start;">

    {{-- Quick Actions --}}
    <div class="card">
        <div class="card-header"><h3>⚡ Quick Actions</h3></div>
        <div class="card-body" style="display:flex;flex-direction:column;gap:.8rem;">
            <a href="{{ route('librarian.books.create') }}" class="btn btn-primary btn-block btn-lg">
                ➕ Add New Resource
            </a>
            <a href="{{ route('librarian.books.index') }}" class="btn btn-navy btn-block">
                📖 Manage My Books
            </a>
            <a href="{{ route('student.search') }}" class="btn btn-secondary btn-block">
                🔍 Browse Library
            </a>
        </div>
    </div>

    {{-- Recently Added --}}
    <div class="card">
        <div class="card-header">
            <h3>🕐 Recently Added</h3>
            <a href="{{ route('librarian.books.index') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0;">
            @forelse($recentBooks as $book)
            <div style="padding:.8rem 1.2rem;border-bottom:1px solid var(--grey-100);display:flex;align-items:center;gap:.8rem;">
                <div style="width:36px;height:36px;background:rgba(13,33,55,.08);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">📄</div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.88rem;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $book->title }}</div>
                    <div style="font-size:.78rem;color:var(--grey-400);">{{ $book->category->name ?? '—' }} · {{ $book->created_at->diffForHumans() }}</div>
                </div>
                <div style="display:flex;gap:.3rem;">
                    <a href="{{ route('librarian.books.edit', $book) }}" class="btn btn-secondary btn-sm">Edit</a>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:2rem;">
                <div class="icon">📭</div>
                <p>You haven't added any books yet.</p>
                <a href="{{ route('librarian.books.create') }}" class="btn btn-primary btn-sm">Add First Book</a>
            </div>
            @endforelse
        </div>
    </div>

</div>

@endsection
