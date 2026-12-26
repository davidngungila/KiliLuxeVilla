<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keywords', function (Blueprint $table) {
            $table->id();
            $table->string('phrase');
            $table->string('group')->default('primary'); // primary|location|commercial
            $table->string('intent')->default('commercial'); // informational|commercial|transactional|navigational
            $table->string('priority')->default('medium'); // high|medium|low
            $table->string('target_page')->nullable(); // seo page_key
            $table->string('source')->default('search_console'); // search_console|import|unverified
            $table->json('competitors')->nullable();
            $table->timestamps();

            $table->index('group');
            $table->index('target_page');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keywords');
    }
};
