<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('stock_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique(); // Số phiếu nhập kho
            $table->date('invoice_date'); // Ngày nhập kho
            $table->string('supplier_name'); // Tên nhà cung cấp
            $table->string('supplier_phone')->nullable(); // SĐT nhà cung cấp
            $table->text('notes')->nullable(); // Ghi chú
            $table->decimal('total_amount', 15, 2); // Tổng tiền nhập kho
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending'); // Trạng thái
            $table->foreignId('created_by')->constrained('users'); // Người tạo phiếu
            $table->timestamps();
        });

        // Bảng chi tiết phiếu nhập kho
        Schema::create('stock_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stock_invoice_id')->constrained()->onDelete('cascade');
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->integer('quantity'); // Số lượng nhập
            $table->decimal('unit_price', 15, 2); // Đơn giá nhập
            $table->decimal('total_price', 15, 2); // Thành tiền
            $table->timestamps();
        });

        // Bảng lịch sử kho
        Schema::create('stock_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('book_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['in', 'out']); // Loại: nhập/xuất
            $table->integer('quantity'); // Số lượng
            $table->integer('quantity_before'); // Số lượng trước
            $table->integer('quantity_after'); // Số lượng sau
            $table->string('reference_type'); // Loại tham chiếu: order, invoice, manual
            $table->unsignedBigInteger('reference_id'); // ID tham chiếu
            $table->text('notes')->nullable(); // Ghi chú
            $table->foreignId('created_by')->constrained('users'); // Người thực hiện
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_movements');
        Schema::dropIfExists('stock_invoice_items');
        Schema::dropIfExists('stock_invoices');
    }
};
