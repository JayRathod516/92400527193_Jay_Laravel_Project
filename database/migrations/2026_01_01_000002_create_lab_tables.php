<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('departments', function (Blueprint $t) {
            $t->id('department_id');
            $t->string('department_name', 100)->unique();
            $t->text('description')->nullable();
            $t->timestamps();
        });
        Schema::create('laboratory_tests', function (Blueprint $t) {
            $t->id('test_id');
            $t->string('test_name', 150);
            $t->string('test_code', 50)->unique();
            $t->foreignId('department_id')->constrained('departments', 'department_id')->restrictOnDelete();
            $t->decimal('price', 10, 2);
            $t->text('preparation_instructions')->nullable();
            $t->enum('availability', ['Available', 'Unavailable'])->default('Available');
            $t->timestamps();
        });
        Schema::create('patients', function (Blueprint $t) {
            $t->id('patient_id');
            $t->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $t->string('patient_reference', 50)->unique();
            $t->string('patient_name', 100);
            $t->string('contact_number', 15)->nullable();
            $t->string('email', 100)->nullable();
            $t->timestamps();
        });
        Schema::create('test_bookings', function (Blueprint $t) {
            $t->id('booking_id');
            $t->foreignId('patient_id')->constrained('patients', 'patient_id')->cascadeOnDelete();
            $t->foreignId('test_id')->constrained('laboratory_tests', 'test_id')->cascadeOnDelete();
            $t->date('booking_date');
            $t->enum('status', ['Pending', 'Confirmed', 'Cancelled'])->default('Pending');
            $t->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('test_bookings');
        Schema::dropIfExists('patients');
        Schema::dropIfExists('laboratory_tests');
        Schema::dropIfExists('departments');
    }
};
