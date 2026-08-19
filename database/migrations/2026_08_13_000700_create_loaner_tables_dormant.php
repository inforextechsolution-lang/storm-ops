<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * DORMANT Phase-1 schema — ships now per Chris requirement #3 so Phase-3 Loaner Fleet
 * Management only adds LOGIC, not surgical schema changes. Indexed for 100+ fleet scale.
 * No UI in Phase 1.
 */
return new class extends Migration {
    public function up(): void
    {
        Schema::create('loaner_statuses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('key');
            $t->string('label');
            $t->unsignedInteger('sort')->default(0);
            $t->string('color')->nullable();
            $t->timestamps();
            $t->unique(['company_id', 'key']);
        });

        Schema::create('loaner_vehicles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('location_id')->nullable()->nullOnDelete();
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('make')->nullable();
            $t->string('model')->nullable();
            $t->string('vin')->nullable();
            $t->string('plate')->nullable();
            $t->unsignedInteger('mileage')->nullable();
            $t->string('status')->default('available');                    // -> loaner_statuses.key (spec 21)
            $t->boolean('active')->default(true);
            $t->text('condition_notes')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['company_id', 'status']);
            $t->index(['company_id', 'vin']);
        });

        Schema::create('loaner_assignments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('loaner_id')->constrained('loaner_vehicles')->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete(); // customer's car in the shop
            $t->foreignId('repair_order_id')->nullable()->nullOnDelete();
            $t->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('out_at')->nullable();
            $t->timestamp('due_at')->nullable();
            $t->timestamp('returned_at')->nullable();
            $t->unsignedInteger('out_mileage')->nullable();
            $t->unsignedInteger('in_mileage')->nullable();
            $t->text('condition_out')->nullable();
            $t->text('condition_in')->nullable();
            $t->string('status')->default('reserved');
            $t->timestamps();
            $t->index(['company_id', 'status']);
            $t->index(['loaner_id', 'status']);
            $t->index(['customer_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loaner_assignments');
        Schema::dropIfExists('loaner_vehicles');
        Schema::dropIfExists('loaner_statuses');
    }
};
