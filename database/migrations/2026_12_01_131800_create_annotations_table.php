<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('annotations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->nullOnDelete();
            $table->string('quote', 300)->nullable();   // optional selected passage
            $table->text('body');
            $table->boolean('is_public')->default(true);
            $table->timestamps();

            $table->index(['article_id', 'is_public']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annotations');
    }
};
