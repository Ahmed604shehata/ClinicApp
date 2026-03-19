<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //* تحفظ سبب وتفاصيل إلغاء الموعد
        //* من ألغى؟         المريض أو الطبيب
        Schema::create('cancellation_policies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();
            $table->foreignId('cancelled_by')->constrained('users')->cascadeOnDelete();
            $table->enum('reason', ['patient_request','doctor_unavailable','emergency','other']);
            $table->text('notes')->nullable();
            $table->unsignedBigInteger('refund_amount_cents')->default(0);                           // refound money
            $table->enum('refund_status', ['none', 'pending','processed'])->default('none');         // refound status
            $table->timestamp('cancelled_at');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cancellation_policies');
    }
};
