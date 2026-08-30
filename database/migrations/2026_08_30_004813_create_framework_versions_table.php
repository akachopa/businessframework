<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('framework_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('framework_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('version');
            $table->jsonb('schema');
            $table->jsonb('renderer_config')->nullable();
            $table->text('change_notes')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['framework_id', 'version']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('framework_versions');
    }
};
