@extends('layouts.public')

@section('title', 'LibraryHub — Explore Knowledge')

@section('content')

{{-- ===== HERO ===== --}}
<section class="hero">
    <div class="hero-content">
        <span class="hero-eyebrow">📚 Academic Library Portal</span>
        <h1>Explore Knowledge<br>Through <span>Keywords</span></h1>
        <p>Search thousands of books, research papers, and PDF resources using powerful keyword-based discovery. Your gateway to academic excellence.</p>

        <form action="{{ route('student.search') }}" method="GET" class="hero-search">
            <input type="text" name="q" placeholder="Search by title, author, keyword…" autocomplete="off">
            <button type="submit">🔍 Search</button>
        </form>

        <div class="hero-stats">
            <div class="hero-stat">
                <span class="num">{{ $totalBooks }}+</span>
                <span class="label">Resources</span>
            </div>
            <div class="hero-stat">
                <span class="num">{{ $categories->count() }}</span>
                <span class="label">Categories</span>
            </div>
            <div class="hero-stat">
                <span class="num">24/7</span>
                <span class="label">Access</span>
            </div>
        </div>
    </div>
</section>

{{-- ===== CATEGORIES ===== --}}
<section class="section" style="background: var(--white);">
    <div class="container">
        <h2 class="section-title text-center">Browse by <span>Category</span></h2>
        <p class="section-subtitle text-center">Explore our curated collection across disciplines</p>

        <div class="categories-grid">
            @forelse($categories as $cat)
            <a href="{{ route('student.search') }}?category={{ $cat->id }}" class="category-card">
                <div class="icon">📂</div>
                <h4>{{ $cat->name }}</h4>
                <p>{{ $cat->books_count }} {{ Str::plural('resource', $cat->books_count) }}</p>
            </a>
            @empty
            <p class="text-muted text-center" style="grid-column: 1/-1;">No categories yet.</p>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== FEATURED BOOKS ===== --}}
<section class="section">
    <div class="container">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:2rem;">
            <div>
                <h2 class="section-title">Featured <span>Resources</span></h2>
                <p class="section-subtitle">Recently added to the collection</p>
            </div>
            <a href="{{ route('student.search') }}" class="btn btn-secondary">View All →</a>
        </div>

        <div class="books-grid">
            @forelse($featuredBooks as $book)
            <div class="book-card">
                <div class="book-cover">
                    📖
                    @if($book->category)
                    <span class="category-dot badge badge-orange">{{ Str::limit($book->category->name, 12) }}</span>
                    @endif
                </div>
                <div class="book-card-body">
                    <div class="book-category">{{ $book->category->name ?? 'Uncategorized' }}</div>
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">by {{ $book->author }}</div>
                </div>
                <div class="book-card-footer">
                    <a href="{{ route('student.books.show', $book) }}" class="btn btn-navy btn-sm btn-block">View Details</a>
                </div>
            </div>
            @empty
            <div class="empty-state" style="grid-column:1/-1;">
                <div class="icon">📭</div>
                <h3>No resources yet</h3>
                <p>Check back soon for new additions.</p>
            </div>
            @endforelse
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
<section class="section" style="background: var(--navy); text-align:center; padding: 4rem 1.5rem;">
    <h2 style="color:var(--white); font-size:2rem; margin-bottom:.75rem;">Ready to Start Exploring?</h2>
    <p style="color:rgba(255,255,255,.65); margin-bottom:2rem; max-width:500px; margin-left:auto; margin-right:auto;">Join thousands of students discovering knowledge through our keyword-based search platform.</p>
    <div style="display:flex; gap:1rem; justify-content:center; flex-wrap:wrap;">
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Get Started Free</a>
        <a href="{{ route('login') }}" class="btn btn-secondary btn-lg" style="background:rgba(255,255,255,.1); color:var(--white); border-color:rgba(255,255,255,.2);">Sign In</a>
    </div>
</section>

@endsection
