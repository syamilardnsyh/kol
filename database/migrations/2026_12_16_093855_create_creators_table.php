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
        Schema::create('creators', function (Blueprint $table) {
        $table->id();
        $table->foreignId('creator_list_id')->constrained('creator_lists')->onDelete('cascade');
        $table->string('name');
        $table->enum('platform', ['instagram', 'tiktok', 'youtube'])->default('instagram');
        $table->string('followers');
        $table->decimal('engagement', 5, 2)->default(0);
        $table->string('email')->nullable();
        $table->string('notes')->nullable();
        $table->boolean('is_favorite')->default(false);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('creators');
    }
};
