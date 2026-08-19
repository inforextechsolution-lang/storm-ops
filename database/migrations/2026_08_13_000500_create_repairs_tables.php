<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('repair_stages', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('key');
            $t->string('label');
            $t->unsignedInteger('sort')->default(0);
            $t->string('color')->nullable();
            $t->boolean('is_terminal')->default(false);
            $t->timestamps();
            $t->unique(['company_id', 'key']);
        });

        Schema::create('repair_orders', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $t->foreignId('storm_id')->nullable()->nullOnDelete();
            $t->string('ro_no');                                           // unique per company
            $t->string('stage')->default('scheduled');                     // -> repair_stages.key (configurable, spec 20)

            // --- future-ready financials for the Phase-4 Commission Engine (Chris req #2) ---
            $t->decimal('estimated_revenue', 10, 2)->default(0);
            $t->decimal('approved_amount', 10, 2)->default(0);             // insurance-approved amount
            $t->decimal('final_amount', 10, 2)->nullable();                // final invoice total
            $t->string('payment_status')->default('unbilled');             // unbilled|invoiced|partially_paid|paid
            $t->timestamp('paid_at')->nullable();

            $t->text('notes')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->unique(['company_id', 'ro_no']);
            $t->index(['company_id', 'stage']);
        });

        Schema::create('repair_stage_history', function (Blueprint $t) {
            $t->id();
            $t->foreignId('repair_order_id')->constrained()->cascadeOnDelete();
            $t->string('stage');
            $t->string('note')->nullable();
            $t->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('created_at')->useCurrent();
            $t->index(['repair_order_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('repair_stage_history');
        Schema::dropIfExists('repair_orders');
        Schema::dropIfExists('repair_stages');
    }
};
