@extends('layouts.app')

@section('title', 'Add New Book')
@section('page-title', 'Add New Resource')
@section('page-subtitle', 'Upload a new book or research paper to the library')

@section('content')

<div style="max-width:780px;">
    <div class="card">
        <div class="card-header">
            <h3>📖 New Library Resource</h3>
            <a href="{{ route('librarian.books.index') }}" class="btn btn-secondary btn-sm">← Back to List</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('librarian.books.store') }}" enctype="multipart/form-data">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.2rem;">
                    {{-- Title --}}
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="title">Book Title <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="title" name="title" class="form-control"
                               value="{{ old('title') }}" placeholder="Enter the full book title" required>
                        @error('title')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- Author --}}
                    <div class="form-group">
                        <label class="form-label" for="author">Author <span style="color:var(--danger);">*</span></label>
                        <input type="text" id="author" name="author" class="form-control"
                               value="{{ old('author') }}" placeholder="Author name(s)" required>
                        @error('author')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- Category --}}
                    <div class="form-group">
                        <label class="form-label" for="category_id">Category <span style="color:var(--danger);">*</span></label>
                        <select id="category_id" name="category_id" class="form-control" required>
                            <option value="">— Select a Category —</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- Published Year --}}
                    <div class="form-group">
                        <label class="form-label" for="published_year">Published Year</label>
                        <input type="number" id="published_year" name="published_year" class="form-control"
                               value="{{ old('published_year') }}" placeholder="{{ date('Y') }}" min="1800" max="{{ date('Y') }}">
                        @error('published_year')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- Keywords --}}
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="keywords">Search Keywords</label>
                        <input type="text" id="keywords" name="keywords" class="form-control"
                               value="{{ old('keywords') }}" placeholder="e.g. machine learning, neural network, AI, deep learning">
                        <div class="form-hint">💡 Separate keywords with commas. These power the search engine.</div>
                        @error('keywords')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- Description --}}
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="description">Description / Abstract</label>
                        <textarea id="description" name="description" class="form-control" rows="5"
                                  placeholder="Brief description or abstract of the resource…">{{ old('description') }}</textarea>
                        @error('description')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    {{-- PDF Upload --}}
                    <div class="form-group" style="grid-column:1/-1;">
                        <label class="form-label" for="file">Upload PDF File</label>
                        <div style="border:2px dashed var(--grey-200);border-radius:var(--radius-sm);padding:1.5rem;text-align:center;background:var(--off-white);transition:border-color .2s;">
                            <div style="font-size:2rem;margin-bottom:.5rem;">📄</div>
                            <input type="file" id="file" name="file" accept=".pdf"
                                   style="display:none;" onchange="updateFileName(this)">
                            <label for="file" class="btn btn-secondary" style="cursor:pointer;">Choose PDF File</label>
                            <div id="file-name" style="margin-top:.6rem;font-size:.85rem;color:var(--grey-400);">No file selected</div>
                            <div class="form-hint" style="margin-top:.3rem;">PDF only · Max 20MB</div>
                        </div>
                        @error('file')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="display:flex;gap:.8rem;margin-top:.5rem;">
                    <button type="submit" class="btn btn-primary btn-lg">✅ Add Resource</button>
                    <a href="{{ route('librarian.books.index') }}" class="btn btn-secondary btn-lg">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
function updateFileName(input) {
    const label = document.getElementById('file-name');
    label.textContent = input.files[0] ? '📎 ' + input.files[0].name : 'No file selected';
}
</script>
@endpush

@endsection
