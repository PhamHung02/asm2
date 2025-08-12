<?php
namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        // Sắp xếp danh mục theo ID tăng dần để đảm bảo thứ tự nhất quán.
        $categories = Category::orderBy('id', 'asc')->paginate(15);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        // Cải tiến: Thêm validation và sử dụng phương thức create() cho gọn.
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name'
        ]);

        Category::create($request->only('name'));

        // Cải tiến: Sử dụng route() helper và flash message.
        return redirect()->route('admin.categories.index')
            ->with('success', 'Thêm danh mục thành công!');
    }

    public function edit(Category $category)
    {
        // Laravel tự động tìm Category từ $id nhờ Route Model Binding
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        // Cải tiến: Thêm validation, bỏ qua chính nó khi kiểm tra unique.
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id
        ]);

        $category->update($request->only('name'));

        return redirect()->route('admin.categories.index')
            ->with('success', 'Cập nhật danh mục thành công!');
    }

    public function destroy(Category $category)
    {
        // Kiểm tra xem danh mục có sách nào liên quan không
        if ($category->books()->exists()) {
            return redirect()->route('admin.categories.index')
                ->with('error', 'Không thể xóa danh mục "' . $category->name . '" vì vẫn còn sách thuộc về nó.');
        }

        $category->delete();
        return redirect()->route('admin.categories.index')->with('success', 'Xóa danh mục thành công!');
    }

    /**
     * API endpoint to get categories
     */
    public function apiIndex()
    {
        $categories = Category::withCount('books')->get();
        
        return response()->json($categories->map(function($category) {
            return [
                'id' => $category->id,
                'name' => $category->name,
                'books_count' => $category->books_count
            ];
        }));
    }
}
