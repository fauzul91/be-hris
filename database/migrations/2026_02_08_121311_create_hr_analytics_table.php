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
        Schema::create('hr_analytics', function (Blueprint $table) {
            $table->id();
            $table->date('report_date');
            $table->string('report_type'); // monthly, quarterly, annual
            $table->integer('total_employees')->default(0);
            $table->integer('active_employees')->default(0);
            $table->integer('inactive_employees')->default(0);
            $table->decimal('total_payroll', 12, 2)->default(0);
            $table->decimal('average_salary', 12, 2)->default(0);
            $table->integer('total_leaves')->default(0);
            $table->integer('present_days')->default(0);
            $table->integer('absent_days')->default(0);
            $table->decimal('employee_satisfaction', 5, 2)->nullable();
            $table->json('department_stats')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hr_analytics');
    }
};
