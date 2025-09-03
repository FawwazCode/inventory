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
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('date', 50);
            $table->string('item_id', 50);
            $table->string('qty', 50);
            $table->text('description'); 
            $table->string('book', 50)->default('-');
            $table->string('physical', 50)->default('-');
            $table->string('difference', 50)->default('-');
            $table->string('opname', 20)->default('no');
            $table->string('status', 50);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};
