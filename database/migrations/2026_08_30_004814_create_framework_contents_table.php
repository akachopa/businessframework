<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_contents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_id')->constrained()->cascadeOnDelete();
            $table->string('locale', 16)->default('id');
            $table->text('overview')->nullable();
            $table->text('problems_solved')->nullable();
            $table->text('when_to_use')->nullable();
            $table->text('when_not_to_use')->nullable();
            $table->text('instructions')->nullable();
            $table->jsonb('concepts')->nullable();
            $table->text('mistakes')->nullable();
            $table->text('tips')->nullable();
            $table->text('limitations')->nullable();
            $table->jsonb('use_cases')->nullable();
            $table->jsonb('references')->nullable();
            $table->timestamps();

            $table->unique(['framework_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_contents');
    }
};
