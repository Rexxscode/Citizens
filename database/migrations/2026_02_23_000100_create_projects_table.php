<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('server_name');
            $table->integer('world_x')->nullable();
            $table->integer('world_y')->nullable();
            $table->integer('world_z')->nullable();
            $table->date('estimated_completion')->nullable();
            $table->enum('status', ['planning', 'in_progress', 'completed', 'delayed'])->default('planning');
            $table->unsignedTinyInteger('difficulty_level')->default(3);
            $table->enum('risk_indicator', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->enum('infrastructure_tier', ['basic', 'advanced', 'legendary'])->default('basic');
            $table->unsignedTinyInteger('difficulty_rating')->default(3);
            $table->json('resource_requirements')->nullable();
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->enum('approval_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'estimated_completion']);
            $table->index(['manager_id', 'approval_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
