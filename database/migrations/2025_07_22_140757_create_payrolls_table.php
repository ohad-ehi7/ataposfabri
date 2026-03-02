<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->id();
            $table->string('payroll_code')->unique();
            $table->foreignId('employee_id')->constrained('employees')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('shift_id')->constrained('shifts')->onDelete('cascade')->onUpdate('cascade');
            $table->foreignId('setting_id')->constrained('settings')->onDelete('cascade')->onUpdate('cascade');
            $table->string('month');
            $table->year('year');    
            $table->decimal('gross_salary', 10, 2);
            $table->decimal('bonus', 10, 2)->nullable();
            $table->decimal('loan_deduction', 10, 2)->nullable(); 
            $table->date('payment_date');
            $table->integer('hours');
            $table->integer('overtime_rate')->nullable(); // taux horaire des heures supplémentaires
            $table->decimal('overtime_amount', 10, 2)->nullable(); // montant total des heures supplémentaires
            $table->boolean('overtime')->default(false)->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payrolls');
    }
};
