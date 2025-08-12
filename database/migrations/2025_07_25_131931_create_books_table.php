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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('image')->nullable(); // Thay đổi từ thumbnail thành image
            $table->string('author');
            $table->text('description')->nullable(); // Thêm trường mô tả
            $table->string('publisher')->nullable(); // Cho phép null
            $table->string('isbn')->nullable(); // Thêm trường ISBN
            $table->date('published_date')->nullable(); // Thay đổi từ publication thành published_date
            $table->decimal('price', 10, 2);
            $table->integer('quantity')->default(1); // Thêm default value
            $table->unsignedBigInteger('category_id');
            $table->foreign('category_id')->references('id')->on('categories')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
