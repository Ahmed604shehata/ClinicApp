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
        //* مواعيد زيارة الطبيب
        Schema::create('time_slots', function (Blueprint $table) {
            $table->id();
            // ربط بالدكتور
            $table->foreignId('doctor_profile_id')->constrained('doctor_profiles')->cascadeOnDelete();

            // اليوم
            $table->enum('day_of_week', [ 'monday','tuesday','wednesday','thursday','friday','saturday','sunday']);

            // وقت البداية والنهاية
            $table->time('start_time');
            $table->time('end_time');

            // مدة كل موعد بالدقائق (مثلاً 30 دقيقة)
            $table->unsignedInteger('slot_duration')->default(30);

            // الحالة (متاح / غير متاح)
            $table->boolean('is_available')->default(true);

            // تكرار أسبوعي
            $table->boolean('is_recurring')->default(true);

            // تاريخ محدد (لو مش recurring)
            $table->date('specific_date')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('time_slots');
    }
};
