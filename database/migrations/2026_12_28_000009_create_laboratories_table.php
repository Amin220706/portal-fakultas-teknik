<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laboratories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 191)->unique();
            $table->string('code', 50)->unique();
            $table->string('category', 100)->nullable()->index();
            $table->string('location')->nullable();
            $table->unsignedInteger('capacity')->nullable();
            $table->string('head')->nullable();
            $table->string('image', 2048)->nullable();
            $table->text('description')->nullable();
            $table->json('facilities')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laboratories');
    }
};
