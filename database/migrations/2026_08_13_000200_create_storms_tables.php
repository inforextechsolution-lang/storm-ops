<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('storms', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('location_id')->nullable()->nullOnDelete();
            $t->string('name');
            $t->date('event_date')->nullable();
            $t->string('status')->default('active');           // seeded per company; configurable (spec 7)
            $t->text('notes')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['company_id', 'status']);
        });

        Schema::create('storm_agents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('storm_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->timestamps();
            $t->unique(['storm_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('storm_agents');
        Schema::dropIfExists('storms');
    }
};
