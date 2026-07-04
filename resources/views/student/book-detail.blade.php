@extends('layouts.app')

@section('title', $book->title)
@section('page-title', 'Book Details')
@section('page-subtitle', 'Full resource information')

@section('content')

{{-- ===== BOOK HERO ===== --}}
<div class="book-detail-hero">
    <div class="book-detail-cover">📖</div>
    <div class="book-detail-meta" style="flex:1;">
        <span class="badge badge-orange" style="margin-bottom:.6rem;">{{ $book->category->name ?? 'Uncategorized' }}</span>
        <h1>{{ $book->title }}</h1>
        <div class="author">✍️ {{ $book->author }}</div>

        <div class="meta-row">
            @if($book->published_year)
            <span class="meta-item">📅 {{ $book->published_year }}</span>
            @endif
            <span class="meta-item">📥 {{ $book->downloads()->count() }} downloads</span>
            <span class="meta-item">🕐 Added {{ $book->created_at->format('M d, Y') }}</span>
        </div>

        @if($book->keywords)
        <div class="keywords-list">
            @foreach($book->keywords_array as $kw)
                <span class="keyword-tag">{{ $kw }}</span>
            @endforeach
        </div>
        @endif

        <div style="margin-top:1.5rem; display:flex; gap:.8rem; flex-wrap:wrap;">
            @if($book->file_path)
                <a href="{{ route('student.books.download', $book) }}" class="btn btn-primary btn-lg">
                    📥 Download PDF
                </a>
            @else
                <span class="btn btn-secondary btn-lg" style="opacity:.5;cursor:not-allowed;">📄 No File Available</span>
            @endif
            <a href="{{ route('student.search') }}" class="btn btn-secondary btn-lg" style="background:rgba(255,255,255,.12);color:var(--white);border-color:rgba(255,255,255,.2);">
                ← Back to Search
            </a>
        </div>
    </div>
</div>

<div style="display:grid; grid-template-columns:2fr 1fr; gap:1.5rem; align-items:start;">

    {{-- Description --}}
    <div class="card">
        <div class="card-header">
            <h3>📋 Description</h3>
        </div>
        <div class="card-body">
            @if($book->description)
                <p style="line-height:1.8;color:var(--grey-600);">{{ $book->description }}</p>
            @else
                <p class="text-muted">No description provided for this resource.</p>
            @endif
        </div>
    </div>

    {{-- Resource Info --}}
    <div class="card">
        <div class="card-header">
            <h3>ℹ️ Resource Info</h3>
        </div>
        <div class="card-body" style="padding:0;">
            <table style="width:100%; border:none;">
                <tbody>
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem; width:40%; border-bottom:1px solid var(--grey-100);">Title</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem; border-bottom:1px solid var(--grey-100);">{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem; border-bottom:1px solid var(--grey-100);">Author</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem; border-bottom:1px solid var(--grey-100);">{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem; border-bottom:1px solid var(--grey-100);">Category</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem; border-bottom:1px solid var(--grey-100);">{{ $book->category->name ?? '—' }}</td>
                    </tr>
                    @if($book->published_year)
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem; border-bottom:1px solid var(--grey-100);">Year</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem; border-bottom:1px solid var(--grey-100);">{{ $book->published_year }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem; border-bottom:1px solid var(--grey-100);">File</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem; border-bottom:1px solid var(--grey-100);">
                            @if($book->file_path)
                                <span class="badge badge-green">✅ PDF Available</span>
                            @else
                                <span class="badge badge-grey">No File</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td style="padding:.7rem 1.2rem; font-weight:600; color:var(--grey-600); font-size:.85rem;">Downloads</td>
                        <td style="padding:.7rem 1.2rem; font-size:.88rem;">{{ $book->downloads()->count() }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Related Books --}}
@if($relatedBooks->count() > 0)
<div class="card" style="margin-top:1.5rem;">
    <div class="card-header">
        <h3>📚 Related Resources</h3>
        <a href="{{ route('student.search') }}?category={{ $book->category_id }}" class="btn btn-secondary btn-sm">View Category</a>
    </div>
    <div class="card-body">
        <div class="books-grid" style="grid-template-columns:repeat(auto-fill,minmax(200px,1fr));">
            @foreach($relatedBooks as $rel)
            <div class="book-card">
                <div class="book-cover" style="height:100px;">📖</div>
                <div class="book-card-body" style="padding:.8rem;">
                    <div class="book-title" style="font-size:.9rem;">{{ $rel->title }}</div>
                    <div class="book-author">by {{ $rel->author }}</div>
                </div>
                <div class="book-card-footer">
                    <a href="{{ route('student.books.show', $rel) }}" class="btn btn-navy btn-sm btn-block">View</a>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

@endsection
