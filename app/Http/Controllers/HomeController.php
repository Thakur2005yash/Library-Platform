<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class HomeController extends Controller
{
    /** Show the public home / landing page */
    public function index()
    {
        $featuredBooks  = Book::active()->with('category')->latest()->take(6)->get();
        $categories     = Category::withCount('books')->get();
        $totalBooks     = Book::active()->count();

        return view('home', compact('featuredBooks', 'categories', 'totalBooks'));
    }
}
