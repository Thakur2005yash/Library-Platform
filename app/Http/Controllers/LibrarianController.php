<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Download;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LibrarianController extends Controller
{
    /**
     * Librarian dashboard with stats.
     */
    public function dashboard()
    {
        $user = Auth::user();
        $myBooks = Book::where('uploaded_by', $user->id)->count();
        $totalBooks = Book::count();
        $totalDownloads = Download::count();
        $recentBooks = Book::where('uploaded_by', $user->id)
            ->with('category')
            ->latest()
            ->take(5)
            ->get();

        return view('librarian.dashboard', compact('myBooks', 'totalBooks', 'totalDownloads', 'recentBooks'));
    }

    /**
     * List all books managed by this librarian.
     */
    public function index()
    {
        $books = Book::where('uploaded_by', Auth::id())
            ->with('category')
            ->latest()
            ->paginate(15);

        return view('librarian.books.index', compact('books'));
    }

    /**
     * Show form to add a new book.
     */
    public function create()
    {
        $categories = Category::all();
        return view('librarian.books.create', compact('categories'));
    }

    /**
     * Store a newly uploaded book.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'keywords'    => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'file'        => 'nullable|file|mimes:pdf|max:20480', // max 20MB
        ]);

        $filePath = null;

        // Handle PDF upload
        if ($request->hasFile('file')) {
            $filePath = $request->file('file')->store('books', 'public');
        }

        Book::create([
            'title'       => $validated['title'],
            'author'      => $validated['author'],
            'description' => $validated['description'] ?? null,
            'keywords'    => $validated['keywords'] ?? null,
            'category_id' => $validated['category_id'],
            'file_path'   => $filePath,
            'uploaded_by' => Auth::id(),
        ]);

        return redirect()->route('librarian.books.index')
            ->with('success', 'Book resource added successfully!');
    }

    /**
     * Show form to edit an existing book.
     */
    public function edit(Book $book)
    {
        // Only the uploader can edit
        if ($book->uploaded_by !== Auth::id()) {
            abort(403);
        }

        $categories = Category::all();
        return view('librarian.books.edit', compact('book', 'categories'));
    }

    /**
     * Update an existing book.
     */
    public function update(Request $request, Book $book)
    {
        if ($book->uploaded_by !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'author'      => 'required|string|max:255',
            'description' => 'nullable|string',
            'keywords'    => 'nullable|string|max:500',
            'category_id' => 'required|exists:categories,id',
            'file'        => 'nullable|file|mimes:pdf|max:20480',
        ]);

        // Handle PDF replacement
        if ($request->hasFile('file')) {
            // Delete old file if exists
            if ($book->file_path) {
                Storage::disk('public')->delete($book->file_path);
            }
            $validated['file_path'] = $request->file('file')->store('books', 'public');
        }

        $book->update([
            'title'       => $validated['title'],
            'author'      => $validated['author'],
            'description' => $validated['description'] ?? null,
            'keywords'    => $validated['keywords'] ?? null,
            'category_id' => $validated['category_id'],
            'file_path'   => $validated['file_path'] ?? $book->file_path,
        ]);

        return redirect()->route('librarian.books.index')
            ->with('success', 'Book resource updated successfully!');
    }

    /**
     * Delete a book and its file.
     */
    public function destroy(Book $book)
    {
        if ($book->uploaded_by !== Auth::id()) {
            abort(403);
        }

        // Remove file from storage
        if ($book->file_path) {
            Storage::disk('public')->delete($book->file_path);
        }

        $book->delete();

        return redirect()->route('librarian.books.index')
            ->with('success', 'Book resource deleted successfully.');
    }
}
