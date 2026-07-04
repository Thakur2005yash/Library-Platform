@extends('layouts.app')

@section('title', 'Search Books')
@section('page-title', 'Search Library')
@section('page-subtitle', 'Find resources using keywords, titles or authors')

@section('content')

<div class="search-layout">

    {{-- ===== FILTER SIDEBAR ===== --}}
    <aside class="search-sidebar">
        <h3>🎛 Filters</h3>

        <form action="{{ route('student.search') }}" method="GET" id="filterForm">
            <input type="hidden" name="q" value="{{ $keyword }}">

            <div class="filter-group">
                <label>Category</label>
                <div class="filter-option">
                    <input type="radio" name="category" value="" id="cat-all"
                           {{ $categoryId === '' ? 'checked' : '' }} onchange="this.form.submit()">
                    <label for="cat-all" style="cursor:pointer;font-size:.88rem;">All Categories</label>
                </div>
                @foreach($categories as $cat)
                <div class="filter-option">
                    <input type="radio" name="category" value="{{ $cat->id }}" id="cat-{{ $cat->id }}"
                           {{ $categoryId == $cat->id ? 'checked' : '' }} onchange="this.form.submit()">
                    <label for="cat-{{ $cat->id }}" style="cursor:pointer;font-size:.88rem;">{{ $cat->name }}</label>
                </div>
                @endforeach
            </div>

            @if($keyword || $categoryId)
            <a href="{{ route('student.search') }}" class="btn btn-secondary btn-sm btn-block" style="margin-top:.5rem;">✕ Clear Filters</a>
            @endif
        </form>
    </aside>

    {{-- ===== RESULTS AREA ===== --}}
    <div>
        {{-- Search Bar --}}
        <form action="{{ route('student.search') }}" method="GET" class="search-bar-main">
            <input type="text" name="q" value="{{ $keyword }}"
                   placeholder="Search by title, author, keyword, description…" autofocus>
            <input type="hidden" name="category" value="{{ $categoryId }}">
            <button type="submit" class="btn btn-primary">🔍 Search</button>
        </form>

        {{-- Results Header --}}
        <div class="search-results-header">
            <h2>
                @if($keyword)
                    Results for "<span class="text-orange">{{ $keyword }}</span>"
                @else
                    All Resources
                @endif
            </h2>
            <span class="result-count">{{ $books->total() }} {{ Str::plural('result', $books->total()) }} found</span>
        </div>

        {{-- Books Grid --}}
        @if($books->count() > 0)
        <div class="books-grid">
            @foreach($books as $book)
            <div class="book-card">
                <div class="book-cover">📖</div>
                <div class="book-card-body">
                    <div class="book-category">{{ $book->category->name ?? 'Uncategorized' }}</div>
                    <div class="book-title">{{ $book->title }}</div>
                    <div class="book-author">by {{ $book->author }}</div>

                    @if($book->keywords)
                    <div class="keywords-list" style="margin-top:.5rem;">
                        @foreach(array_slice($book->keywords_array, 0, 3) as $kw)
                            <span class="keyword-tag" style="background:rgba(13,33,55,.08);color:var(--navy);border-color:rgba(13,33,55,.15);">{{ $kw }}</span>
                        @endforeach
                    </div>
                    @endif
                </div>
                <div class="book-card-footer">
                    <a href="{{ route('student.books.show', $book) }}" class="btn btn-navy btn-sm btn-block">View Details</a>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Pagination --}}
        <div class="pagination-wrapper" style="margin-top:2rem;">
            {{ $books->links('partials.pagination') }}
        </div>

        @else
        <div class="empty-state">
            <div class="icon">🔍</div>
            <h3>No results found</h3>
            <p>Try different keywords or browse all categories.</p>
            <a href="{{ route('student.search') }}" class="btn btn-primary">Clear Search</a>
        </div>
        @endif
    </div>

</div>
@endsection
