<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockMovement extends Model
{
    protected $fillable = [
        'book_id',
        'type',
        'quantity',
        'quantity_before',
        'quantity_after',
        'reference_type',
        'reference_id',
        'notes',
        'created_by'
    ];

    /**
     * Get the book this movement refers to
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Get the user who created this movement
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get type text in Vietnamese
     */
    public function getTypeText(): string
    {
        return match($this->type) {
            'in' => 'Nhập kho',
            'out' => 'Xuất kho',
            default => 'Không xác định'
        };
    }

    /**
     * Get type badge class
     */
    public function getTypeBadgeClass(): string
    {
        return match($this->type) {
            'in' => 'bg-success',
            'out' => 'bg-danger',
            default => 'bg-secondary'
        };
    }

    /**
     * Get reference text
     */
    public function getReferenceText(): string
    {
        return match($this->reference_type) {
            'order' => 'Đơn hàng #' . $this->reference_id,
            'invoice' => 'Phiếu nhập #' . $this->reference_id,
            'manual' => 'Điều chỉnh thủ công',
            default => 'Không xác định'
        };
    }
}
