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
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // اسم المنتج أو العنصر
            $table->string('slug')->unique(); // اسم المنتج أو العنصر
            $table->text('description')->nullable(); // الوصف
            $table->string('logo_image')->nullable(); // الوصف
            $table->string('cover_image')->nullable(); 
            $table->enum('status', ['active','inactive'])->default('active'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store');
    }
};
