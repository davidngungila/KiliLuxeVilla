<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keyword_metrics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('keyword_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            $table->decimal('position', 6, 2)->nullable();
            $table->unsignedBigInteger('impressions')->default(0);
            $table->unsignedBigInteger('clicks')->default(0);
            $table->decimal('ctr', 8, 6)->default(0); // stored as a fraction (0–1)
            $table->string('source')->default('search_console');
            $table->timestamps();

            $table->unique(['keyword_id', 'date', 'source']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keyword_metrics');
    }
};
