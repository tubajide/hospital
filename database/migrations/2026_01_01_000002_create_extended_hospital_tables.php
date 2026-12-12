<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->text('body');
            $table->enum('category', ['general', 'immunization', 'clinic_hours', 'emergency'])->default('general');
            $table->enum('audience', ['public', 'all', 'doctors', 'patients'])->default('public');
            $table->boolean('is_active')->default(true);
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('published_at')->index();
            $table->timestamps();
        });

        Schema::create('wards', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('wing', 120);
            $table->unsignedSmallInteger('total_beds')->default(6);
            $table->string('nurse_in_charge', 120)->nullable();
            $table->timestamps();
        });

        Schema::create('ward_beds', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ward_id')->constrained('wards')->cascadeOnDelete();
            $table->string('bed_code', 30)->unique();
            $table->enum('status', ['available', 'occupied', 'cleaning'])->default('available')->index();
            $table->foreignId('patient_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('admission_notes')->nullable();
            $table->dateTime('admitted_at')->nullable();
            $table->timestamps();
        });

        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 30)->unique();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('category', ['consultation', 'laboratory', 'pharmacy', 'maternity', 'ward'])->default('consultation');
            $table->string('description', 220);
            $table->decimal('amount', 10, 2);
            $table->enum('payment_method', ['cash', 'transfer', 'sochema', 'nhia', 'waiver'])->default('cash');
            $table->enum('status', ['unpaid', 'paid', 'waived'])->default('unpaid')->index();
            $table->dateTime('issued_at')->index();
            $table->dateTime('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('medications', function (Blueprint $table) {
            $table->id();
            $table->string('sku', 30)->unique();
            $table->string('name', 150);
            $table->string('category', 80);
            $table->string('form', 60);
            $table->unsignedInteger('stock_quantity')->default(0);
            $table->unsignedInteger('reorder_level')->default(25);
            $table->decimal('unit_price', 10, 2)->default(0);
            $table->date('expiry_date')->nullable();
            $table->timestamps();
        });

        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 30)->unique();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->constrained('users')->cascadeOnDelete();
            $table->string('test_name', 150);
            $table->enum('category', ['hematology', 'urinalysis', 'microbiology', 'imaging'])->default('hematology');
            $table->enum('priority', ['routine', 'urgent'])->default('routine');
            $table->enum('status', ['ordered', 'sample_collected', 'completed'])->default('ordered')->index();
            $table->text('result_summary')->nullable();
            $table->dateTime('ordered_at')->index();
            $table->dateTime('completed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('care_milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('doctor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('track_type', ['antenatal', 'immunization'])->index();
            $table->string('milestone_title', 160);
            $table->unsignedTinyInteger('gestational_weeks')->nullable();
            $table->date('edd')->nullable();
            $table->unsignedSmallInteger('fetal_heart_rate')->nullable();
            $table->decimal('fundal_height_cm', 4, 1)->nullable();
            $table->string('urine_protein', 30)->nullable();
            $table->string('vaccine_name', 120)->nullable();
            $table->string('dose_number', 40)->nullable();
            $table->enum('status', ['scheduled', 'completed'])->default('scheduled');
            $table->text('notes')->nullable();
            $table->date('visit_date')->index();
            $table->timestamps();
        });

        Schema::create('hospital_notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 160);
            $table->text('message');
            $table->enum('type', ['appointment', 'prescription', 'lab', 'billing', 'announcement'])->default('appointment');
            $table->boolean('is_read')->default(false)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hospital_notifications');
        Schema::dropIfExists('care_milestones');
        Schema::dropIfExists('lab_orders');
        Schema::dropIfExists('medications');
        Schema::dropIfExists('invoices');
        Schema::dropIfExists('ward_beds');
        Schema::dropIfExists('wards');
        Schema::dropIfExists('announcements');
    }
};
