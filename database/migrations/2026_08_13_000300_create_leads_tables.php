<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lead_statuses', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->string('key');
            $t->string('label');
            $t->unsignedInteger('sort')->default(0);
            $t->boolean('is_lost')->default(false);
            $t->string('color')->nullable();
            $t->timestamps();
            $t->unique(['company_id', 'key']);
        });

        Schema::create('leads', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('storm_id')->nullable()->nullOnDelete();
            $t->foreignId('agent_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('first_name');
            $t->string('last_name')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('address')->nullable();
            $t->string('source')->nullable();                  // door|referral|yard-sign|website|...
            $t->string('status')->default('new');              // -> lead_statuses.key (configurable)
            $t->timestamp('follow_up_at')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['company_id', 'status']);
            $t->index(['company_id', 'agent_id']);
            $t->index(['phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leads');
        Schema::dropIfExists('lead_statuses');
    }
};
