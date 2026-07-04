<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    /**
     * Student dashboard — show recent searches hint and stats.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $downloadCount = Download::where('user_id', $user->id)->count();
        $recentDownloads = Download::where('user_id', $user->id)
            ->with('book.category')
            ->latest()
            ->take(5)
            ->get();
        $totalBooks = Book::count();
        $categories = Category::withCount('books')->get();

        return view('student.dashboard', compact('downloadCount', 'recentDownloads', 'totalBooks', 'categories'));
    }

    /**
     * Search books by keyword and/or category filter.
     */
    public function search(Request $request)
    {
        $keyword = $request->input('q', '');
        $categoryId = $request->input('category', '');

        $books = Book::with('category')
            ->search($keyword)
            ->inCategory($categoryId)
            ->paginate(12)
            ->withQueryString();

        $categories = Category::all();

        return view('student.search', compact('books', 'keyword', 'categoryId', 'categories'));
    }

    /**
     * Show book details page.
     */
    public function show(Book $book)
    {
        $book->load('category', 'uploader');
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->take(4)
            ->get();

        return view('student.book-detail', compact('book', 'relatedBooks'));
    }

    /**
     * Download a book PDF and log the download.
     */
    public function download(Book $book)
    {
        if (!$book->file_path) {
            return back()->with('error', 'No file available for this resource.');
        }

        // Log download (avoid duplicates per user per book if desired — here we allow multiple)
        Download::create([
            'user_id' => Auth::id(),
            'book_id' => $book->id,
        ]);

        // Stream the file download
        $filePath = storage_path('app/public/' . $book->file_path);

        if (!file_exists($filePath)) {
            return back()->with('error', 'File not found on server.');
        }

        return response()->download($filePath, basename($book->file_path));
    }

    /**
     * Show the student's download history.
     */
    public function downloads()
    {
        $downloads = Download::where('user_id', Auth::id())
            ->with('book.category')
            ->latest()
            ->paginate(15);

        return view('student.downloads', compact('downloads'));
    }
}
