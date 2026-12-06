<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_inventory_histories', function (Blueprint $table) {
            $table->increments('history_id');

            $table->integer('copy_id');
            $table->integer('item_id');

            $table->enum('activity_type', [
                'BOOK_ADDED',
                'BORROWED',
                'RETURNED',
                'MARKED_LOST',
                'MARKED_DAMAGED',
            ]);

            $table->text('description')->nullable();

            $table->dateTime('activity_date');

            $table->timestamps();

            $table->index('copy_id');
            $table->index('item_id');
            $table->index('activity_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_inventory_histories');
    }
};