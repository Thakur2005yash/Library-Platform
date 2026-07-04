@extends('layouts.app')

@section('title', 'Student Dashboard')
@section('page-title', 'My Dashboard')
@section('page-subtitle', 'Welcome back, ' . auth()->user()->name)

@section('content')

{{-- Stats Row --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon orange">📥</div>
        <div class="stat-info">
            <h2>{{ $downloadCount }}</h2>
            <p>Total Downloads</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon navy">📚</div>
        <div class="stat-info">
            <h2>{{ $totalBooks }}</h2>
            <p>Available Resources</p>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green">📂</div>
        <div class="stat-info">
            <h2>{{ $categories->count() }}</h2>
            <p>Categories</p>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; align-items:start;">

    {{-- Quick Search --}}
    <div class="card">
        <div class="card-header">
            <h3>🔍 Quick Search</h3>
        </div>
        <div class="card-body">
            <form action="{{ route('student.search') }}" method="GET">
                <div class="form-group">
                    <label class="form-label">Search Keywords</label>
                    <input type="text" name="q" class="form-control" placeholder="Enter title, author or keyword…">
                </div>
                <div class="form-group">
                    <label class="form-label">Filter by Category</label>
                    <select name="category" class="form-control">
                        <option value="">All Categories</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->books_count }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary btn-block">🔍 Search Library</button>
            </form>
        </div>
    </div>

    {{-- Recent Downloads --}}
    <div class="card">
        <div class="card-header">
            <h3>📥 Recent Downloads</h3>
            <a href="{{ route('student.downloads') }}" class="btn btn-secondary btn-sm">View All</a>
        </div>
        <div class="card-body" style="padding:0;">
            @forelse($recentDownloads as $dl)
            <div style="padding:.85rem 1.2rem; border-bottom:1px solid var(--grey-100); display:flex; align-items:center; gap:.8rem;">
                <div style="width:36px;height:36px;background:rgba(244,123,32,.1);border-radius:var(--radius-sm);display:flex;align-items:center;justify-content:center;font-size:1.1rem;flex-shrink:0;">📄</div>
                <div style="flex:1;min-width:0;">
                    <div style="font-weight:600;font-size:.88rem;color:var(--navy);white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $dl->book->title ?? 'Unknown' }}</div>
                    <div style="font-size:.78rem;color:var(--grey-400);">{{ $dl->book->category->name ?? '—' }} · {{ $dl->created_at->diffForHumans() }}</div>
                </div>
                <a href="{{ route('student.books.show', $dl->book_id) }}" class="btn btn-secondary btn-sm">View</a>
            </div>
            @empty
            <div class="empty-state" style="padding:2rem;">
                <div class="icon">📭</div>
                <p>No downloads yet.<br>Start exploring the library!</p>
                <a href="{{ route('student.search') }}" class="btn btn-primary btn-sm">Browse Books</a>
            </div>
            @endforelse
        </div>
    </div>

</div>

{{-- Browse Categories --}}
<div class="card" style="margin-top:1.5rem;">
    <div class="card-header">
        <h3>📂 Browse by Category</h3>
        <a href="{{ route('student.search') }}" class="btn btn-secondary btn-sm">Search All</a>
    </div>
    <div class="card-body">
        <div class="categories-grid" style="grid-template-columns:repeat(auto-fill,minmax(150px,1fr));">
            @foreach($categories as $cat)
            <a href="{{ route('student.search') }}?category={{ $cat->id }}" class="category-card">
                <div class="icon">📂</div>
                <h4>{{ $cat->name }}</h4>
                <p>{{ $cat->books_count }} books</p>
            </a>
            @endforeach
        </div>
    </div>
</div>

@endsection
