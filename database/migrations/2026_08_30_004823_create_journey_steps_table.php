<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journey_steps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journey_id')->constrained()->cascadeOnDelete();
            $table->foreignId('framework_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('step_no');
            $table->string('title')->nullable();
            $table->text('instruction')->nullable();
            $table->boolean('optional')->default(false);
            $table->timestamps();

            $table->unique(['journey_id', 'step_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journey_steps');
    }
};
