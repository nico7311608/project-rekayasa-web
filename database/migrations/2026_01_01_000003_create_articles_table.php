<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('articles', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->string('author');
            $t->longText('content');
            $t->string('thumbnail')->nullable();
            $t->date('published_at');
            $t->enum('status', ['draft', 'published'])->default('published');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('articles'); }
};
