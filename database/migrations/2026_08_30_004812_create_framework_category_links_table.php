<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_category_links', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_id')->constrained()->cascadeOnDelete();
            $table->foreignId('framework_category_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['framework_id', 'framework_category_id'], 'framework_category_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_category_links');
    }
};
