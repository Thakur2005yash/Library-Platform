@extends('layouts.app')

@section('title', 'My Downloads')
@section('page-title', 'My Downloads')
@section('page-subtitle', 'Your complete download history')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>📥 Download History</h3>
        <a href="{{ route('student.search') }}" class="btn btn-primary btn-sm">🔍 Find More Books</a>
    </div>

    @if($downloads->count() > 0)
    <div class="table-wrapper" style="box-shadow:none; border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Book Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>Downloaded</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($downloads as $i => $dl)
                <tr>
                    <td style="color:var(--grey-400); font-size:.85rem;">{{ $downloads->firstItem() + $i }}</td>
                    <td>
                        <div style="font-weight:600; color:var(--navy);">{{ $dl->book->title ?? 'Deleted Resource' }}</div>
                    </td>
                    <td style="color:var(--grey-600);">{{ $dl->book->author ?? '—' }}</td>
                    <td>
                        @if($dl->book && $dl->book->category)
                            <span class="badge badge-navy">{{ $dl->book->category->name }}</span>
                        @else
                            <span class="text-muted">—</span>
                        @endif
                    </td>
                    <td style="color:var(--grey-400); font-size:.85rem;">
                        {{ $dl->created_at->format('M d, Y') }}<br>
                        <small>{{ $dl->created_at->diffForHumans() }}</small>
                    </td>
                    <td>
                        @if($dl->book)
                        <div style="display:flex;gap:.4rem;">
                            <a href="{{ route('student.books.show', $dl->book_id) }}" class="btn btn-secondary btn-sm">👁 View</a>
                            @if($dl->book->file_path)
                            <a href="{{ route('student.books.download', $dl->book_id) }}" class="btn btn-primary btn-sm">📥</a>
                            @endif
                        </div>
                        @else
                            <span class="text-muted no-file">Removed</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <div class="pagination-wrapper">
            {{ $downloads->links('partials.pagination') }}
        </div>
    </div>

    @else
    <div class="card-body">
        <div class="empty-state">
            <div class="icon">📭</div>
            <h3>No downloads yet</h3>
            <p>Search and download resources from the library to see them here.</p>
            <a href="{{ route('student.search') }}" class="btn btn-primary">🔍 Browse Library</a>
        </div>
    </div>
    @endif
</div>

@endsection
