<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// - product_size_chart => (todo)
// - shipping_id => (todo foreign id)
// - guarantee_id => (todo foreign id)

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('produks', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
            // 
            $table->string('product_title');
            $table->string('product_description');
            $table->float('review_avg');
            $table->integer('review_count');
            $table->float('product_price');
            $table->json('product_varian');
            $table->integer('product_sizes');
            $table->json('product_picts');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produks');
    }
};
