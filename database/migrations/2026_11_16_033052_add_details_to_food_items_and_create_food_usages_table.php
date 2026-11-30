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
        Schema::table('food_items', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('name');
            $table->decimal('purchase_price', 12, 2)->default(0)->after('unit');
            $table->date('purchase_date')->nullable()->after('purchase_price');
        });

        Schema::create('food_usages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('food_item_id')->nullable()->constrained('food_items')->nullOnDelete();
            $table->string('item_name');
            $table->string('category')->default('Lainnya');
            $table->string('quantity')->default('1');
            $table->string('unit')->default('pcs');
            $table->string('type')->default('consumed'); // consumed, wasted
            $table->string('reason')->nullable(); // e.g. 'Dimasak untuk makan malam', 'Kedaluwarsa/Membusuk'
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->dateTime('used_at');
            $table->timestamps();

            $table->index(['user_id', 'type', 'used_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('food_usages');

        Schema::table('food_items', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'purchase_price', 'purchase_date']);
        });
    }
};
