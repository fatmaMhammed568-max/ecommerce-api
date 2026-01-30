<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('note')->nullable();
            $table->string('image')->nullable();
            $table->unsignedBigInteger('user_add_id')->nullable();
            $table->unsignedBigInteger('category_id')->nullable(); // القسم الأب
            $table->timestamps();
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->foreign('user_add_id')
                  ->references('id')->on('users')
                  ->nullOnDelete();

            $table->foreign('category_id')
                  ->references('id')->on('categories')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
