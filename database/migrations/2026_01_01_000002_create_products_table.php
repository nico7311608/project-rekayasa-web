<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $t) {
            $t->id();
            $t->foreignId('category_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->unsignedInteger('price');
            $t->unsignedInteger('stock')->default(0);
            $t->string('weight')->nullable();
            $t->text('description')->nullable();
            $t->string('image')->nullable();
            $t->boolean('is_available')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('products'); }
};
