<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Category;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sortable = ['id', 'title', 'price', 'author'];
        $sort = request('sort');
        $orderBy = in_array($sort, $sortable) ? $sort : 'id';
        $query = Book::with('category');
        
        // Tìm kiếm theo tiêu đề hoặc tác giả
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }
        
        // Tìm kiếm theo danh mục
        if ($category_id = request('category')) {
            $query->where('category_id', $category_id);
        }
        
        $books = $query->orderBy($orderBy)->paginate(12)->appends(request()->query());
        $categories = Category::all();
        
        return view('books.index', compact('books', 'categories'));
    }

    public function adminIndex()
    {
        $sortable = ['id', 'title', 'price', 'author'];
        $sort = request('sort');
        $orderBy = in_array($sort, $sortable) ? $sort : 'id';
        $query = Book::with('category');
        
        // Tìm kiếm theo tiêu đề hoặc tác giả
        if ($search = request('search')) {
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%$search%")
                  ->orWhere('author', 'like', "%$search%");
            });
        }
        
        // Tìm kiếm theo danh mục
        if ($category_id = request('category')) {
            $query->where('category_id', $category_id);
        }
        
        $books = $query->orderBy($orderBy)->paginate(12)->appends(request()->query());
        $categories = Category::all();
        
        return view('admin.books.index', compact('books', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('books.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'published_date' => 'nullable|date',
            'price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('uploads/books', 'public');
            $validated['image'] = 'storage/' . $path;
        }

        // Set default values
        $validated['quantity'] = $validated['quantity'] ?? 1;
        $validated['published_date'] = $validated['published_date'] ?? now();

        Book::create($validated);
        return redirect()->route('books.index')->with('success', 'Đã thêm sách thành công!');
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        
        // Get related books from the same category
        $relatedBooks = Book::where('category_id', $book->category_id)
            ->where('id', '!=', $book->id)
            ->limit(6)
            ->get();
            
        return view('books.show', compact('book', 'relatedBooks'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $book = Book::findOrFail($id);
        $categories = Category::all();
        return view('books.edit', compact('book', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'publisher' => 'nullable|string|max:255',
            'isbn' => 'nullable|string|max:20',
            'published_date' => 'nullable|date',
            'price' => 'required|numeric|min:0',
            'quantity' => 'nullable|integer|min:0',
            'category_id' => 'required|exists:categories,id',
        ]);

        $book = Book::findOrFail($id);
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('uploads/books', 'public');
            $validated['image'] = 'storage/' . $path;
        } else {
            unset($validated['image']);
        }

        // Set default values
        $validated['quantity'] = $validated['quantity'] ?? 1;

        $book->update($validated);
        return redirect()->route('books.show', $book->id)->with('success', 'Đã cập nhật sách thành công!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Đã xóa sách thành công!');
    }

    /**
     * API endpoint to get books data for JavaScript
     */
    public function apiIndex()
    {
        $books = Book::select('id', 'title', 'author', 'price', 'image')
                    ->get()
                    ->map(function($book) {
                        return [
                            'id' => $book->id,
                            'title' => $book->title,
                            'author' => $book->author,
                            'price' => (float) $book->price,
                            'image' => $book->image ? asset($book->image) : 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80'
                        ];
                    });
        
        return response()->json($books);
    }
}
