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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Relations
            $table->foreignId('appointment_id')->constrained('appointments')->cascadeOnDelete();  //^ ربط الدفع بالحجز — لو الحجز حُذف، الدفع يُحذف معه
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();                //^ من قام بالدفع (المريض)
            $table->foreignId('payment_method_id')->constrained('payment_methods')->cascadeOnDelete();  //^ البطاقة المستخدمة — nullable لأن الدفع النقدي لا يحتاج بطاقة، لو البطاقة حُذفت يصبح null وليس cascade

            // Provider Info
            $table->enum('provider', ['stripe', 'paypal', 'cash'])->default('cash');              //^ من أين تم الدفع — Stripe أو PayPal أو نقداً
            $table->string('provider_payment_id')->nullable();        // Stripe charge ID         //^ رقم العملية من Stripe مثل ch_3MqLiJLkdIwHu7ix0Dt8Idhv
            $table->string('provider_customer_id')->nullable();       // Stripe customer ID       //^ رقم العميل في Stripe مثل cus_NffrFeUfNV2Hib

            // Amount
            $table->unsignedBigInteger('amount_cents');               // 50000 = 500.00            //^ المبلغ بالسنت — مثلاً 50000 = 500.00 جنيه السبب: تجنب أخطاء الأرقام العشرية في الحسابات
            $table->unsignedBigInteger('refunded_cents')->default(0);                              //^ المبلغ المسترجع — 0 افتراضياً
 
            $table->char('currency', 3)->default('EGP');                                          //^ العملة بـ 3 أحرف — EGP أو USD أو EUR

            // Status
            $table->enum('status',['initiated','requires_action','succeeded','failed','refunded','partially_refunded'])->default('initiated');

            // Extra
            $table->timestamp('paid_at')->nullable();                                            //^ وقت نجاح الدفع تحديداً

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
