<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('company_id')->nullable()->after('id')->nullOnDelete();
            $t->string('role')->default('office')->after('email');        // super_admin|owner|manager|agent|office|tech
            $t->string('office_cell')->nullable()->after('role');          // SMS ping target (Phase 3)
            $t->boolean('active')->default(true)->after('office_cell');
            $t->index(['company_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->dropIndex(['company_id', 'role']);
            $t->dropConstrainedForeignId('company_id');
            $t->dropColumn(['role', 'office_cell', 'active']);
        });
    }
};
