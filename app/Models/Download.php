<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Download extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'book_id', 'ip_address'];

    // ─── Relationships ─────────────────────────────────────────────────────────

    /** The user who downloaded */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /** The book that was downloaded */
    public function book()
    {
        return $this->belongsTo(Book::class);
    }
}
