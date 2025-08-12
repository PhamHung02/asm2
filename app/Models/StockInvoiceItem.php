<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockInvoiceItem extends Model
{
    protected $fillable = [
        'stock_invoice_id',
        'book_id',
        'quantity',
        'unit_price',
        'total_price'
    ];

    protected $casts = [
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
    ];

    /**
     * Get the stock invoice this item belongs to
     */
    public function stockInvoice(): BelongsTo
    {
        return $this->belongsTo(StockInvoice::class);
    }

    /**
     * Get the book this item refers to
     */
    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    /**
     * Calculate total price
     */
    public function calculateTotalPrice(): void
    {
        $this->total_price = $this->quantity * $this->unit_price;
    }
}
