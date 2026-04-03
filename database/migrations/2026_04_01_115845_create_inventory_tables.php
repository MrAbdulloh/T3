<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {

        Schema::create('providers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('parent_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->foreignId('provider_id')->nullable()->constrained('providers')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->timestamps();

            $table->index('category_id');
        });

        Schema::create('storages', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        Schema::create('batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('provider_id')->constrained()->onDelete('cascade');
            $table->string('batch_number')->nullable();
            $table->timestamp('received_at');
            $table->timestamps();

            $table->index('received_at');
        });

//        Schema::create('batch_items', function (Blueprint $table) {
//            $table->id();
//            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
//            $table->foreignId('product_id')->constrained()->onDelete('cascade');
//            $table->foreignId('storage_id')->constrained()->onDelete('cascade');
//
//            $table->integer('initial_quantity');
//            $table->integer('remaining_quantity');
//            $table->timestamps();
//
//
//        });


        Schema::create('batch_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('storage_id')->constrained()->onDelete('cascade');
            $table->integer('initial_quantity');
            $table->integer('remaining_quantity');
            $table->integer('purchase_price');
            $table->timestamps();
            $table->index(['product_id', 'remaining_quantity']);
        });


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('batch_items');
        Schema::dropIfExists('batches');
        Schema::dropIfExists('storages');
        Schema::dropIfExists('products');
        Schema::dropIfExists('categories');
        Schema::dropIfExists('providers');
    }
};
