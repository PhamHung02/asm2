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
        $categories = Category::withCount('books')->get();
        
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
            'category_id' => 'nullable|exists:categories,id',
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
        $book = Book::with(['category', 'approvedComments.user'])->findOrFail($id);
        
        // Increment view count
        $book->incrementViewCount();
        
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
        
        // Check if this is an admin route
        if (request()->is('admin/*')) {
            return view('admin.books.edit', compact('book', 'categories'));
        }
        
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
            'category_id' => 'nullable|exists:categories,id',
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
        
        // Check if this is an admin route
        if (request()->is('admin/*')) {
            return redirect()->route('admin.books.index')->with('success', 'Đã cập nhật sách thành công!');
        }
        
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
        $books = Book::select('id', 'title', 'author', 'price', 'image', 'view_count', 'created_at')
                    ->with('category:id,name')
                    ->get()
                    ->map(function($book) {
                        return [
                            'id' => $book->id,
                            'title' => $book->title,
                            'author' => $book->author,
                            'price' => (float) $book->price,
                            'image' => $book->image ? asset($book->image) : 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80',
                            'view_count' => $book->view_count,
                            'category' => $book->category ? $book->category->name : null,
                            'published_date' => $book->created_at->format('Y-m-d')
                        ];
                    });
        
        return response()->json($books);
    }

    /**
     * API endpoint to get book details
     */
    public function apiShow(Book $book)
    {
        $book->load(['category', 'approvedComments.user']);
        
        return response()->json([
            'id' => $book->id,
            'title' => $book->title,
            'author' => $book->author,
            'description' => $book->description,
            'publisher' => $book->publisher,
            'isbn' => $book->isbn,
            'published_date' => $book->published_date?->format('Y-m-d'),
            'price' => (float) $book->price,
            'quantity' => $book->quantity,
            'view_count' => $book->view_count,
            'image' => $book->image ? asset($book->image) : 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80',
            'category' => $book->category ? [
                'id' => $book->category->id,
                'name' => $book->category->name
            ] : null,
            'comments' => $book->approvedComments->map(function($comment) {
                return [
                    'id' => $comment->id,
                    'content' => $comment->content,
                    'user' => [
                        'id' => $comment->user->id,
                        'name' => $comment->user->name
                    ],
                    'created_at' => $comment->created_at->format('Y-m-d H:i:s')
                ];
            }),
            'created_at' => $book->created_at->format('Y-m-d H:i:s')
        ]);
    }

    /**
     * API endpoint to get books by category
     */
    public function apiBooksByCategory(Category $category)
    {
        $books = Book::where('category_id', $category->id)
                    ->select('id', 'title', 'author', 'price', 'image', 'view_count', 'created_at')
                    ->orderBy('view_count', 'desc')
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function($book) {
                        return [
                            'id' => $book->id,
                            'title' => $book->title,
                            'author' => $book->author,
                            'price' => (float) $book->price,
                            'image' => $book->image ? asset($book->image) : 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80',
                            'view_count' => $book->view_count,
                            'published_date' => $book->created_at->format('Y-m-d')
                        ];
                    });
        
        return response()->json([
            'category' => [
                'id' => $category->id,
                'name' => $category->name
            ],
            'books' => $books,
            'total' => $books->count()
        ]);
    }

    /**
     * Get book details for the shopping cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getBookDetails(Request $request)
    {
        $validated = $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'integer',
        ]);

        $ids = $validated['ids'];

        if (empty($ids)) {
            return response()->json([]);
        }

        // Select only the necessary fields for the cart
        // Filter out non-existent books instead of failing the entire request
        $books = Book::whereIn('id', $ids)
                    ->get(['id', 'title', 'author', 'price', 'image'])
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
