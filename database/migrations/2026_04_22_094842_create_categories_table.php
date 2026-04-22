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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');          
            $table->text('description')->nullable();  
            $table->integer('parent_id')->nullable();   
            $table->boolean('is_active')->default(true);    
            $table->timestamps(); // created_at и updated_at

            // Внешний ключ на саму таблицу для иерархии категорий
            $table->foreign('parent_id')
                ->references('id')
                ->on('categories')
                ->onDelete('SET NULL');

            // Индекс по названию для ускорения поиска
            $table->index('name');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
