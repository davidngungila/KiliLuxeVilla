<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Message templates are stored once per language, so the same key must be
     * allowed to exist for both "en" and "sw". The original table made the
     * key unique on its own, which blocked the second locale.
     */
    public function up(): void
    {
        Schema::table('message_templates', function (Blueprint $table) {
            $table->dropUnique('message_templates_key_unique');
            $table->unique(['key', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::table('message_templates', function (Blueprint $table) {
            $table->dropUnique(['key', 'locale']);
            $table->unique('key');
        });
    }
};
