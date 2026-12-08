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
        Schema::create('storage_tips', function (Blueprint $table): void {
            $table->id();
            $table->string('category', 40)->index();
            $table->string('category_label', 80);
            $table->string('title', 150);
            $table->string('storage', 120);
            $table->string('icon', 16)->default('🥬');
            $table->string('duration', 80);
            $table->string('priority', 40)->default('Standar');
            $table->text('do_guidance');
            $table->text('dont_guidance');
            $table->string('temp', 60);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('storage_tips');
    }
};
