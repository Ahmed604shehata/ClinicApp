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
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained('specialties')->cascadeOnDelete();
            $table->text('bio')->nullable();
            $table->enum('status',['active' , 'off-duty', 'busy'])->default('active');

            $table->decimal('rating', 3, 2)->default(0);
            $table->integer('experience_years')->nullable()->default(0);
            $table->decimal('consultation_fee', 8, 2);

            $table->decimal('session_price', 8, 2);
            $table->integer('license_number')->unique();       //license_number رقم الترخيص
            $table->boolean('is_available')->default(true);

            //^ map Location 
            //& $table->decimal('latitude', 10, 7)->nullable();
            //& $table->decimal('longitude', 10, 7)->nullable();
            //& $table->string('clinic_address')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctor_profiles');
    }
};
