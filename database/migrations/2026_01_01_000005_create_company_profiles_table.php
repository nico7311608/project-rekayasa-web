<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('company_profiles', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->text('description');
            $t->text('vision')->nullable();
            $t->text('mission')->nullable();
            $t->string('address');
            $t->string('phone');
            $t->string('email');
            $t->string('operational_hours')->nullable();
            $t->string('logo')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('company_profiles'); }
};
