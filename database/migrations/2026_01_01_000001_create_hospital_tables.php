<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doctor_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('specialty', 100);
            $table->string('department', 100);
            $table->string('license_number', 50)->unique();
            $table->string('room_number', 30)->nullable();
            $table->unsignedTinyInteger('years_experience')->default(5);
            $table->decimal('consultation_fee', 8, 2)->default(150.00);
            $table->enum('status', ['available', 'in_consultation', 'on_rounds', 'off_duty'])->default('available');
            $table->text('bio')->nullable();
            $table->timestamps();
        });

        Schema::create('patient_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('mrn', 30)->unique();
            $table->date('date_of_birth')->nullable();
            $table->enum('gender', ['Male', 'Female', 'Other'])->nullable();
            $table->string('blood_group', 10)->nullable();
            $table->text('allergies')->nullable();
            $table->text('chronic_conditions')->nullable();
            $table->string('emergency_contact_name', 120)->nullable();
            $table->string('emergency_contact_phone', 30)->nullable();
            $table->string('insurance_provider', 120)->nullable();
            $table->string('address', 255)->nullable();
            $table->timestamps();
        });

        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('appointment_code', 24)->unique();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('scheduled_at')->index();
            $table->enum('visit_type', ['in_person', 'follow_up', 'telehealth', 'urgent'])->default('in_person');
            $table->enum('status', ['pending', 'confirmed', 'in_progress', 'completed', 'cancelled'])->default('pending')->index();
            $table->string('room_number', 30)->nullable();
            $table->text('reason');
            $table->text('doctor_notes')->nullable();
            $table->timestamps();
        });

        Schema::create('medical_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('appointment_id')->nullable()->constrained('appointments')->nullOnDelete();
            $table->enum('record_type', ['consultation', 'lab_result', 'imaging', 'discharge'])->default('consultation');
            $table->string('diagnosis', 200);
            $table->text('symptoms')->nullable();
            $table->text('treatment_plan')->nullable();
            $table->string('blood_pressure', 20)->nullable();
            $table->unsignedSmallInteger('heart_rate')->nullable();
            $table->decimal('temperature', 4, 1)->nullable();
            $table->unsignedTinyInteger('spo2')->nullable();
            $table->decimal('weight_kg', 5, 1)->nullable();
            $table->dateTime('recorded_at')->index();
            $table->timestamps();
        });

        Schema::create('prescriptions', function (Blueprint $table) {
            $table->id();
            $table->string('rx_number', 24)->unique();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->string('medication_name', 150);
            $table->string('dosage', 80);
            $table->string('frequency', 100);
            $table->string('duration', 80);
            $table->text('instructions')->nullable();
            $table->enum('status', ['active', 'completed', 'refill_requested'])->default('active')->index();
            $table->dateTime('prescribed_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prescriptions');
        Schema::dropIfExists('medical_records');
        Schema::dropIfExists('appointments');
        Schema::dropIfExists('patient_profiles');
        Schema::dropIfExists('doctor_profiles');
    }
};
