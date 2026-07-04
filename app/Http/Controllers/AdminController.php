<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Download;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Admin dashboard with system-wide stats.
     */
    public function dashboard()
    {
        $totalUsers     = User::count();
        $totalBooks     = Book::count();
        $totalDownloads = Download::count();
        $totalCategories = Category::count();

        // Recent activity: latest downloads
        $recentActivity = Download::with('user', 'book')
            ->latest()
            ->take(10)
            ->get();

        // User breakdown by role
        $students   = User::where('role', 'student')->count();
        $librarians = User::where('role', 'librarian')->count();
        $admins     = User::where('role', 'admin')->count();

        return view('admin.dashboard', compact(
            'totalUsers', 'totalBooks', 'totalDownloads', 'totalCategories',
            'recentActivity', 'students', 'librarians', 'admins'
        ));
    }

    // ==================== USER MANAGEMENT ====================

    /**
     * List all users.
     */
    public function users(Request $request)
    {
        $search = $request->input('search', '');
        $users = User::when($search, function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    /**
     * Show form to edit a user's role.
     */
    public function editUser(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    /**
     * Update a user's role.
     */
    public function updateUser(Request $request, User $user)
    {
        $request->validate([
            'role' => 'required|in:student,librarian,admin',
            'name' => 'required|string|max:255',
        ]);

        $user->update([
            'name' => $request->name,
            'role' => $request->role,
        ]);

        return redirect()->route('admin.users')
            ->with('success', "User '{$user->name}' updated successfully.");
    }

    /**
     * Delete a user.
     */
    public function destroyUser(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return redirect()->route('admin.users')
            ->with('success', 'User deleted successfully.');
    }

    // ==================== CATEGORY MANAGEMENT ====================

    /**
     * List all categories.
     */
    public function categories()
    {
        $categories = Category::withCount('books')->latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    /**
     * Show form to create a category.
     */
    public function createCategory()
    {
        return view('admin.categories.create');
    }

    /**
     * Store a new category.
     */
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name',
            'description' => 'nullable|string',
        ]);

        Category::create($request->only('name', 'description'));

        return redirect()->route('admin.categories')
            ->with('success', 'Category created successfully.');
    }

    /**
     * Show form to edit a category.
     */
    public function editCategory(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    /**
     * Update a category.
     */
    public function updateCategory(Request $request, Category $category)
    {
        $request->validate([
            'name'        => 'required|string|max:255|unique:categories,name,' . $category->id,
            'description' => 'nullable|string',
        ]);

        $category->update($request->only('name', 'description'));

        return redirect()->route('admin.categories')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Delete a category.
     */
    public function destroyCategory(Category $category)
    {
        if ($category->books()->count() > 0) {
            return back()->with('error', 'Cannot delete category with existing books.');
        }
        $category->delete();
        return redirect()->route('admin.categories')
            ->with('success', 'Category deleted successfully.');
    }
}
