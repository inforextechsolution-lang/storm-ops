<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('lead_id')->nullable()->nullOnDelete();        // trace: which lead became this customer
            $t->string('first_name');
            $t->string('last_name')->nullable();
            $t->string('phone')->nullable();
            $t->string('email')->nullable();
            $t->string('address')->nullable();
            $t->text('notes')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['company_id', 'last_name']);
            $t->index(['phone']);
        });

        Schema::create('vehicles', function (Blueprint $t) {
            $t->id();
            $t->foreignId('company_id')->constrained()->cascadeOnDelete();
            $t->foreignId('customer_id')->constrained()->cascadeOnDelete(); // many vehicles per customer (spec 8/9)
            $t->unsignedSmallInteger('year')->nullable();
            $t->string('make')->nullable();
            $t->string('model')->nullable();
            $t->string('vin')->nullable();
            $t->string('plate')->nullable();
            $t->unsignedInteger('mileage')->nullable();
            $t->string('color')->nullable();
            $t->text('damage_desc')->nullable();
            $t->string('insurer_name')->nullable();                        // quick-prefill anchors; full claim entity = Phase 3
            $t->string('policy_no')->nullable();
            $t->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamps();
            $t->softDeletes();
            $t->index(['company_id', 'vin']);                              // VIN search must be FAST (spec 31)
            $t->index(['plate']);
        });

        Schema::create('vehicle_photos', function (Blueprint $t) {
            $t->id();
            $t->foreignId('vehicle_id')->constrained()->cascadeOnDelete();
            $t->string('path');
            $t->string('caption')->nullable();
            $t->unsignedInteger('sort')->default(0);
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vehicle_photos');
        Schema::dropIfExists('vehicles');
        Schema::dropIfExists('customers');
    }
};
