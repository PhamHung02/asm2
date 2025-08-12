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
        Schema::table('orders', function (Blueprint $table) {
            // Xóa các trường liên quan đến yêu cầu hủy đơn
            $table->dropColumn([
                'cancel_request_status',
                'cancel_request_reason',
                'cancel_request_at',
                'cancel_approved_at',
                'cancel_rejected_at',
                'cancel_rejection_reason'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            // Thêm lại các trường nếu cần rollback
            $table->enum('cancel_request_status', [
                'none',         // Không có yêu cầu
                'pending',      // Chờ admin xử lý
                'approved',     // Admin đã chấp nhận
                'rejected'      // Admin đã từ chối
            ])->default('none')->after('status');
            
            $table->text('cancel_request_reason')->nullable()->after('cancel_request_status');
            $table->timestamp('cancel_request_at')->nullable()->after('cancel_request_reason');
            $table->timestamp('cancel_approved_at')->nullable()->after('cancel_request_at');
            $table->timestamp('cancel_rejected_at')->nullable()->after('cancel_approved_at');
            $table->text('cancel_rejection_reason')->nullable()->after('cancel_rejected_at');
        });
    }
};
