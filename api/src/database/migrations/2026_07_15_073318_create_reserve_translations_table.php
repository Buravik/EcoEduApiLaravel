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
        Schema::create('reserve_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reserve_id')->constrained()->cascadeOnDelete();
            $table->string('locale');
            $table->string('name', 300);
            $table->text('text')->nullable();
            $table->timestamps();
            $table->unique(['reserve_id', 'locale']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reserve_translations');
    }
};
