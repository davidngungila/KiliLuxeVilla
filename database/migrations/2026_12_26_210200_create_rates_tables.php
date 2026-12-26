<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rate_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->decimal('base_nightly', 12, 2)->default(0);
            $table->decimal('weekend_nightly', 12, 2)->default(0);
            $table->decimal('cleaning_fee', 12, 2)->default(0);
            $table->decimal('extra_guest_fee', 12, 2)->default(0);
            $table->unsignedTinyInteger('extra_guest_after')->default(4);
            $table->unsignedTinyInteger('max_guests')->default(8);
            $table->decimal('tax_percent', 5, 2)->default(0);
            $table->decimal('long_stay_discount_percent', 5, 2)->default(0);
            $table->unsignedTinyInteger('long_stay_min_nights')->default(7);
            $table->string('currency', 8)->default('USD');
            $table->boolean('is_default')->default(false);
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('rate_seasons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rate_plan_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->date('start_date')->index();
            $table->date('end_date')->index();
            $table->decimal('nightly_rate', 12, 2)->default(0);
            $table->unsignedTinyInteger('min_nights')->default(1);
            $table->unsignedTinyInteger('priority')->default(0);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->string('type')->default('percent'); // percent|fixed
            $table->decimal('value', 12, 2)->default(0);
            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();
            $table->unsignedTinyInteger('min_nights')->default(1);
            $table->unsignedInteger('usage_limit')->nullable();
            $table->unsignedInteger('used_count')->default(0);
            $table->boolean('active')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('rate_histories', function (Blueprint $table) {
            $table->id();
            $table->string('rateable_type');
            $table->unsignedBigInteger('rateable_id');
            $table->string('field');
            $table->string('old_value')->nullable();
            $table->string('new_value')->nullable();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['rateable_type', 'rateable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rate_histories');
        Schema::dropIfExists('promos');
        Schema::dropIfExists('rate_seasons');
        Schema::dropIfExists('rate_plans');
    }
};
