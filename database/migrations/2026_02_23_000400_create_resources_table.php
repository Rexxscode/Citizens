<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('minecraft-core');
            $table->enum('rarity', ['common', 'uncommon', 'rare', 'epic', 'legendary'])->default('common');
            $table->string('unit')->default('blocks');
            $table->boolean('is_custom')->default(false);
            $table->unsignedBigInteger('global_stock')->default(0);
            $table->unsignedBigInteger('reserved_stock')->default(0);
            $table->unsignedBigInteger('threshold')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->unique(['name', 'category']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resources');
    }
};
