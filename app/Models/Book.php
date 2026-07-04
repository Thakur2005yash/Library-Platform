<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'description',
        'keywords',
        'file_path',
        'cover_image',
        'category_id',
        'uploaded_by',
        'is_active',
        'published_year',
        'download_count',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'download_count' => 'integer',
    ];

    // ─── Relationships ─────────────────────────────────────────────────────────

    /** Category this book belongs to */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /** Librarian who uploaded this book */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    /** All downloads of this book */
    public function downloads()
    {
        return $this->hasMany(Download::class);
    }

    // ─── Scopes ────────────────────────────────────────────────────────────────

    /**
     * Scope: search across title, author, keywords, description.
     * Uses LIKE queries with %keyword% for broad matching.
     */
    public function scopeSearch($query, string $term)
    {
        return $query->where(function ($q) use ($term) {
            $q->where('title', 'LIKE', "%{$term}%")
              ->orWhere('author', 'LIKE', "%{$term}%")
              ->orWhere('keywords', 'LIKE', "%{$term}%")
              ->orWhere('description', 'LIKE', "%{$term}%");
        });
    }

    /** Scope: only active books */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope: filter by category ID (empty string / null = no filter)
     */
    public function scopeInCategory($query, $categoryId)
    {
        if (!empty($categoryId)) {
            $query->where('category_id', $categoryId);
        }
        return $query;
    }

    // ─── Helpers ───────────────────────────────────────────────────────────────

    /** Return keywords as array */
    public function getKeywordsArrayAttribute(): array
    {
        if (empty($this->keywords)) {
            return [];
        }
        return array_map('trim', explode(',', $this->keywords));
    }

    /** Check if this book has a downloadable file */
    public function hasFile(): bool
    {
        return !empty($this->file_path);
    }
}
