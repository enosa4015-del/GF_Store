<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'order_type')) {
                $table->enum('order_type', ['ready', 'custom'])->default('ready')->after('status');
            }
            if (!Schema::hasColumn('orders', 'estimated_prep_time')) {
                $table->integer('estimated_prep_time')->nullable()->comment('بالدقائق')->after('total');
            }
            if (!Schema::hasColumn('orders', 'prep_started_at')) {
                $table->timestamp('prep_started_at')->nullable()->after('estimated_prep_time');
            }
            if (!Schema::hasColumn('orders', 'prep_completed_at')) {
                $table->timestamp('prep_completed_at')->nullable()->after('prep_started_at');
            }
            if (!Schema::hasColumn('orders', 'assigned_to')) {
                $table->foreignId('assigned_to')->nullable()->constrained('admins')->onDelete('set null')->after('branch_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['order_type', 'estimated_prep_time', 'prep_started_at', 'prep_completed_at', 'assigned_to']);
        });
    }
};
