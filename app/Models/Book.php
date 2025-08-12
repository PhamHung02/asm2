<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use App\Models\StockMovement;

class Book extends Model
{
    protected $fillable = [
        'title', 'image', 'author', 'description', 'publisher', 'isbn', 'published_date', 'price', 'quantity', 'view_count', 'category_id'
    ];

    protected $casts = [
        'published_date' => 'date',
        'price' => 'decimal:2',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments()
    {
        return $this->comments(); // Hiển thị tất cả bình luận
    }

    public function incrementViewCount()
    {
        $this->increment('view_count');
    }

    /**
     * Get the book's image URL
     */
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return $this->image;
        }
        
        // Return specific book cover images based on title
        $title = strtolower($this->title);
        
        // Vietnamese books
        if (str_contains($title, 'dế mèn phiêu lưu ký') || str_contains($title, 'de men phieu luu ky')) {
            return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'truyện kiều') || str_contains($title, 'truyen kieu')) {
            return 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'nhật ký trong tù') || str_contains($title, 'nhat ky trong tu')) {
            return 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'số đỏ') || str_contains($title, 'so do')) {
            return 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'tắt đèn') || str_contains($title, 'tat den')) {
            return 'https://images.unsplash.com/photo-1513475382585-d06e58bcb0e0?auto=format&fit=crop&w=400&q=80';
        }
        
        // Science books
        if (str_contains($title, 'lược sử thời gian') || str_contains($title, 'luoc su thoi gian') || str_contains($title, 'brief history of time')) {
            return 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'sinh học phân tử') || str_contains($title, 'sinh hoc phan tu') || str_contains($title, 'molecular biology')) {
            return 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'vũ trụ') || str_contains($title, 'vu tru') || str_contains($title, 'universe')) {
            return 'https://images.unsplash.com/photo-1462331940025-496dfbfc7564?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'hóa học') || str_contains($title, 'hoa hoc') || str_contains($title, 'chemistry')) {
            return 'https://images.unsplash.com/photo-1532187863486-abf9dbad1b69?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'vật lý') || str_contains($title, 'vat ly') || str_contains($title, 'physics')) {
            return 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4?auto=format&fit=crop&w=400&q=80';
        }
        
        // Literature books
        if (str_contains($title, 'tiểu thuyết') || str_contains($title, 'tieu thuyet') || str_contains($title, 'novel')) {
            return 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'thơ') || str_contains($title, 'poetry') || str_contains($title, 'poem')) {
            return 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80';
        }
        
        // Children's books
        if (str_contains($title, 'thiếu nhi') || str_contains($title, 'thieu nhi') || str_contains($title, 'children')) {
            return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'truyện cổ tích') || str_contains($title, 'truyen co tich') || str_contains($title, 'fairy tale')) {
            return 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80';
        }
        
        // Business books
        if (str_contains($title, 'kinh doanh') || str_contains($title, 'business') || str_contains($title, 'marketing')) {
            return 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=400&q=80';
        }
        
        if (str_contains($title, 'tài chính') || str_contains($title, 'tai chinh') || str_contains($title, 'finance')) {
            return 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=400&q=80';
        }
        
        // History books
        if (str_contains($title, 'lịch sử') || str_contains($title, 'lich su') || str_contains($title, 'history')) {
            return 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80';
        }
        
        // Philosophy books
        if (str_contains($title, 'triết học') || str_contains($title, 'triet hoc') || str_contains($title, 'philosophy')) {
            return 'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=400&q=80';
        }
        
        // Technology books
        if (str_contains($title, 'công nghệ') || str_contains($title, 'cong nghe') || str_contains($title, 'technology') || str_contains($title, 'programming')) {
            return 'https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=400&q=80';
        }
        
        // Health books
        if (str_contains($title, 'y học') || str_contains($title, 'y hoc') || str_contains($title, 'medical') || str_contains($title, 'health')) {
            return 'https://images.unsplash.com/photo-1559757148-5c350d0d3c56?auto=format&fit=crop&w=400&q=80';
        }
        
        // Art books
        if (str_contains($title, 'nghệ thuật') || str_contains($title, 'nghe thuat') || str_contains($title, 'art')) {
            return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80';
        }
        
        // Travel books
        if (str_contains($title, 'du lịch') || str_contains($title, 'du lich') || str_contains($title, 'travel')) {
            return 'https://images.unsplash.com/photo-1488646953014-85cb44e25828?auto=format&fit=crop&w=400&q=80';
        }
        
        // Cooking books
        if (str_contains($title, 'nấu ăn') || str_contains($title, 'nau an') || str_contains($title, 'cooking') || str_contains($title, 'recipe')) {
            return 'https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?auto=format&fit=crop&w=400&q=80';
        }
        
        // Default book cover based on category
        if ($this->category) {
            $categoryName = strtolower($this->category->name);
            
            if (str_contains($categoryName, 'khoa học') || str_contains($categoryName, 'science')) {
                return 'https://images.unsplash.com/photo-1457369804613-52c61a468e7d?auto=format&fit=crop&w=400&q=80';
            }
            
            if (str_contains($categoryName, 'văn học') || str_contains($categoryName, 'literature')) {
                return 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?auto=format&fit=crop&w=400&q=80';
            }
            
            if (str_contains($categoryName, 'thiếu nhi') || str_contains($categoryName, 'children')) {
                return 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=400&q=80';
            }
            
            if (str_contains($categoryName, 'kinh doanh') || str_contains($categoryName, 'business')) {
                return 'https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=400&q=80';
            }
            
            if (str_contains($categoryName, 'lịch sử') || str_contains($categoryName, 'history')) {
                return 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80';
            }
        }
        
        // Generic book cover as last resort
        return 'https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&w=400&q=80';
    }

    /**
     * Get formatted price
     */
    public function getFormattedPriceAttribute()
    {
        return number_format($this->price) . ' VNĐ';
    }

    /**
     * Get short description
     */
    public function getShortDescriptionAttribute()
    {
        if ($this->description) {
            return Str::limit($this->description, 150);
        }
        return 'Chưa có mô tả cho cuốn sách này.';
    }

    /**
     * Check if book is out of stock
     */
    public function isOutOfStock(): bool
    {
        return $this->quantity <= 0;
    }

    /**
     * Check if book is low in stock
     */
    public function isLowStock(int $threshold = 10): bool
    {
        return $this->quantity <= $threshold;
    }

    /**
     * Decrease stock quantity
     */
    public function decreaseStock(int $quantity, string $referenceType, int $referenceId, string $notes = null): bool
    {
        if ($this->quantity < $quantity) {
            return false; // Not enough stock
        }

        $quantityBefore = $this->quantity;
        $this->quantity -= $quantity;
        $this->save();

        // Log stock movement
        StockMovement::create([
            'book_id' => $this->id,
            'type' => 'out',
            'quantity' => $quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $this->quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => auth()->id() ?? 1
        ]);

        return true;
    }

    /**
     * Increase stock quantity
     */
    public function increaseStock(int $quantity, string $referenceType, int $referenceId, string $notes = null): void
    {
        $quantityBefore = $this->quantity;
        $this->quantity += $quantity;
        $this->save();

        // Log stock movement
        StockMovement::create([
            'book_id' => $this->id,
            'type' => 'in',
            'quantity' => $quantity,
            'quantity_before' => $quantityBefore,
            'quantity_after' => $this->quantity,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'notes' => $notes,
            'created_by' => auth()->id() ?? 1
        ]);
    }
}
