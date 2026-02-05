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
        Schema::create('gema_book_category', function (Blueprint $table) {
            $table->foreignId('gema_books_id')->constrained()->onDelete('cascade');
            $table->foreignId('gema_category_id')->constrained()->onDelete('cascade');
            $table->primary(['gema_books_id', 'gema_category_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gema_book_category_pivot');
    }
};
