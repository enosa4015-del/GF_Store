<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity');
            $table->enum('status', ['pending', 'approved', 'in_production', 'ready', 'shipped', 'completed', 'cancelled'])->default('pending');
            $table->integer('estimated_minutes')->nullable()->comment('مدة التصنيع المتوقعة بالدقائق');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->text('production_notes')->nullable()->comment('ملاحظات التصنيع الداخلية');
            $table->text('admin_notes')->nullable()->comment('ملاحظات للإدارة');
            $table->string('assigned_to')->nullable()->comment('المسؤول عن التصنيع');
            $table->json('attachments')->nullable()->comment('صور بعد التصنيع');
            $table->boolean('is_late')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->foreignId('updated_by')->nullable()->constrained('admins')->onDelete('set null');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_orders');
    }
};
