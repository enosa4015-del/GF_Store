<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_status_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_order_id')->constrained()->onDelete('cascade');
            $table->enum('from_status', ['pending', 'approved', 'in_production', 'ready', 'shipped', 'completed', 'cancelled'])->nullable();
            $table->enum('to_status', ['pending', 'approved', 'in_production', 'ready', 'shipped', 'completed', 'cancelled']);
            $table->text('notes')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_status_logs');
    }
};
