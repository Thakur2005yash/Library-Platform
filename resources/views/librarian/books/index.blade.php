@extends('layouts.app')

@section('title', 'Manage Books')
@section('page-title', 'Manage Books')
@section('page-subtitle', 'Edit or remove your uploaded resources')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>📚 My Book Resources</h3>
        <a href="{{ route('librarian.books.create') }}" class="btn btn-primary btn-sm">➕ Add New Book</a>
    </div>

    @if($books->count() > 0)
    <div class="table-wrapper" style="box-shadow:none;border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Author</th>
                    <th>Category</th>
                    <th>File</th>
                    <th>Keywords</th>
                    <th>Added</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($books as $i => $book)
                <tr>
                    <td style="color:var(--grey-400);font-size:.82rem;">{{ $books->firstItem() + $i }}</td>
                    <td>
                        <div style="font-weight:600;color:var(--navy);max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $book->title }}</div>
                    </td>
                    <td style="color:var(--grey-600);">{{ $book->author }}</td>
                    <td>
                        <span class="badge badge-navy">{{ $book->category->name ?? '—' }}</span>
                    </td>
                    <td>
                        @if($book->file_path)
                            <span class="badge badge-green">✅ PDF</span>
                        @else
                            <span class="badge badge-grey">No File</span>
                        @endif
                    </td>
                    <td style="max-width:150px;">
                        @if($book->keywords)
                            <div style="white-space:nowrap;overflow:hidden;text-overflow:ellipsis;font-size:.8rem;color:var(--grey-400);">{{ Str::limit($book->keywords, 40) }}</div>
                        @else
                            <span class="text-muted no-file">None</span>
                        @endif
                    </td>
                    <td style="font-size:.82rem;color:var(--grey-400);">{{ $book->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:.4rem;">
                            <a href="{{ route('student.books.show', $book) }}" class="btn btn-secondary btn-sm">👁</a>
                            <a href="{{ route('librarian.books.edit', $book) }}" class="btn btn-navy btn-sm">✏️ Edit</a>
                            <form method="POST" action="{{ route('librarian.books.destroy', $book) }}" onsubmit="return confirm('Delete this book permanently?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">🗑</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        <div class="pagination-wrapper">
            {{ $books->links('partials.pagination') }}
        </div>
    </div>

    @else
    <div class="card-body">
        <div class="empty-state">
            <div class="icon">📭</div>
            <h3>No books uploaded yet</h3>
            <p>Start building your library collection by adding your first resource.</p>
            <a href="{{ route('librarian.books.create') }}" class="btn btn-primary">➕ Add First Book</a>
        </div>
    </div>
    @endif
</div>

@endsection
