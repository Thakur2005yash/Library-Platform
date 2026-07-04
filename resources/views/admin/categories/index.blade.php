@extends('layouts.app')

@section('title', 'Manage Categories')
@section('page-title', 'Manage Categories')
@section('page-subtitle', 'Organise the library collection by subject categories')

@section('content')

<div class="card">
    <div class="card-header">
        <h3>📂 All Categories</h3>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-primary btn-sm">➕ Add Category</a>
    </div>

    @if($categories->count() > 0)
    <div class="table-wrapper" style="box-shadow:none;border-radius:0;">
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Books</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($categories as $i => $cat)
                <tr>
                    <td style="color:var(--grey-400);font-size:.82rem;">{{ $categories->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.6rem;">
                            <span style="font-size:1.2rem;">📂</span>
                            <span style="font-weight:600;color:var(--navy);">{{ $cat->name }}</span>
                        </div>
                    </td>
                    <td style="color:var(--grey-600);font-size:.88rem;max-width:220px;">
                        {{ $cat->description ? Str::limit($cat->description, 60) : '—' }}
                    </td>
                    <td>
                        <a href="{{ route('student.search') }}?category={{ $cat->id }}" style="font-weight:700;color:var(--orange);">
                            {{ $cat->books_count }}
                        </a>
                    </td>
                    <td style="font-size:.82rem;color:var(--grey-400);">{{ $cat->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="display:flex;gap:.4rem;">
                            <a href="{{ route('admin.categories.edit', $cat) }}" class="btn btn-navy btn-sm">✏️ Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $cat) }}"
                                  onsubmit="return confirm('Delete category \'{{ addslashes($cat->name) }}\'? Only possible if it has no books.')">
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
            {{ $categories->links('partials.pagination') }}
        </div>
    </div>

    @else
    <div class="card-body">
        <div class="empty-state">
            <div class="icon">📂</div>
            <h3>No categories yet</h3>
            <p>Create categories to organise the library collection.</p>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">➕ Create First Category</a>
        </div>
    </div>
    @endif
</div>

@endsection
