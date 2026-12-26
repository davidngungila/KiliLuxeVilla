<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('guest_id')->nullable()->constrained()->nullOnDelete();

            $table->timestamp('checked_in_at')->nullable();
            $table->foreignId('checked_in_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('checked_out_at')->nullable();
            $table->foreignId('checked_out_by')->nullable()->constrained('users')->nullOnDelete();

            $table->unsignedTinyInteger('guest_count')->default(1);
            $table->string('arrival_time')->nullable();
            $table->string('departure_time')->nullable();
            $table->boolean('early_check_in')->default(false);
            $table->boolean('late_check_out')->default(false);

            $table->json('checkin_checklist')->nullable();
            $table->json('checkout_checklist')->nullable();
            $table->json('checkout_photos')->nullable();

            $table->text('damage_notes')->nullable();
            $table->decimal('damage_charge', 12, 2)->default(0);
            $table->decimal('deposit_held', 12, 2)->default(0);
            $table->decimal('deposit_returned', 12, 2)->default(0);

            $table->string('key_issued')->nullable();
            $table->text('access_notes')->nullable();
            $table->string('housekeeping_status')->default('dirty'); // dirty|cleaning|inspected|ready
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('housekeeping_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservation_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('stay_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->string('type')->default('cleaning')->index(); // cleaning|pool|garden|laundry|inspection
            $table->string('location')->nullable(); // room/area
            $table->string('status')->default('dirty')->index(); // dirty|cleaning|inspected|ready|done
            $table->string('priority')->default('medium');
            $table->date('due_date')->nullable();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->json('checklist')->nullable();
            $table->json('photos')->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('linen_items', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category')->default('linen'); // linen|towel|other
            $table->unsignedInteger('total')->default(0);
            $table->unsignedInteger('in_use')->default(0);
            $table->unsignedInteger('in_laundry')->default(0);
            $table->unsignedInteger('damaged')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('maintenance_tasks', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('category')->default('other')->index();
            $table->string('priority')->default('medium')->index(); // low|medium|high|urgent
            $table->string('status')->default('open')->index(); // open|in_progress|resolved|deferred
            $table->string('location')->nullable();
            $table->foreignId('asset_id')->nullable();

            $table->text('description')->nullable();
            $table->json('photos')->nullable();

            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('supplier_id')->nullable();
            $table->decimal('estimated_cost', 12, 2)->default(0);
            $table->decimal('actual_cost', 12, 2)->default(0);

            $table->boolean('scheduled')->default(false);
            $table->date('scheduled_date')->nullable()->index();
            $table->date('due_date')->nullable()->index();
            $table->timestamp('resolved_at')->nullable();
            $table->text('resolution_notes')->nullable();

            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('maintenance_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('maintenance_task_id')->constrained()->cascadeOnDelete();
            $table->string('action');
            $table->text('note')->nullable();
            $table->decimal('cost', 12, 2)->default(0);
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_logs');
        Schema::dropIfExists('maintenance_tasks');
        Schema::dropIfExists('linen_items');
        Schema::dropIfExists('housekeeping_tasks');
        Schema::dropIfExists('stays');
    }
};
