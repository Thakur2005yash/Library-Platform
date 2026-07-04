@extends('layouts.app')

@section('title', 'Add Category')
@section('page-title', 'Add Category')
@section('page-subtitle', 'Create a new subject category')

@section('content')

<div style="max-width:520px;">
    <div class="card">
        <div class="card-header">
            <h3>📂 New Category</h3>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm">← Back</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Category Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name') }}" placeholder="e.g. Computer Science, Mathematics…" required autofocus>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3"
                              placeholder="Optional short description of this category…">{{ old('description') }}</textarea>
                    @error('description')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div style="display:flex;gap:.8rem;">
                    <button type="submit" class="btn btn-primary">✅ Create Category</button>
                    <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
