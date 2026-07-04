<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create books/resources table with keyword search support.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->text('description')->nullable();
            // Comma-separated keywords for search
            $table->text('keywords')->nullable();
            // Path to uploaded PDF in storage
            $table->string('file_path')->nullable();
            $table->string('cover_image')->nullable();
            $table->integer('download_count')->default(0);
            // Foreign key to categories
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            // Who uploaded this resource
            $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
            $table->boolean('is_active')->default(true);
            $table->year('published_year')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
