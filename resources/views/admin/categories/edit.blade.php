@extends('layouts.app')

@section('title', 'Edit Category')
@section('page-title', 'Edit Category')
@section('page-subtitle', 'Update category details')

@section('content')

<div style="max-width:520px;">
    <div class="card">
        <div class="card-header">
            <h3>✏️ Edit: {{ $category->name }}</h3>
            <a href="{{ route('admin.categories') }}" class="btn btn-secondary btn-sm">← Back</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.categories.update', $category) }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label" for="name">Category Name <span style="color:var(--danger);">*</span></label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name', $category->name) }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea id="description" name="description" class="form-control" rows="3">{{ old('description', $category->description) }}</textarea>
                    @error('description')<div class="form-error">{{ $message }}</div>@enderror
                </div>

                <div style="background:var(--off-white);padding:.8rem 1rem;border-radius:var(--radius-sm);margin-bottom:1.2rem;font-size:.85rem;color:var(--grey-600);">
                    📊 This category currently contains <strong>{{ $category->books_count }}</strong> {{ Str::plural('book', $category->books_count) }}.
                </div>

                <div style="display:flex;gap:.8rem;">
                    <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                    <a href="{{ route('admin.categories') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
