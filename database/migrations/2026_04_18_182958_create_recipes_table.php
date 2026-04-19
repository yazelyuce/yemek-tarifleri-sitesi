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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            // İlişkiler (Foreign Keys)
            $table->unsignedBigInteger('user_id')->nullable(); // Şimdilik auth olmadığı için nullable yaptık
            $table->foreignId('category_id')->nullable()->constrained()->onDelete('set null');

            // Temel Bilgiler
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');

            // Süreler ve Porsiyon
            $table->integer('prep_time');
            $table->integer('cook_time');
            $table->integer('servings'); // Porsiyon bilgisi eklendi

            $table->string('image_path')->nullable();
            $table->timestamps();
            $table->softDeletes(); // deleted_at alanı eklendi
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
