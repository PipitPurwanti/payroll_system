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
        Schema::create('payrolldatas', function (Blueprint $table) {
        $table->id();
        $table->integer('year');
        $table->integer('month');
        $table->foreignId('employee_id')->constrained('employeedatas')->onDelete('cascade');
        $table->decimal('basicSalary', 16, 2)->default(0);
        $table->decimal('allowance', 16, 2)->default(0); // Menambahkan default value
        $table->decimal('overtime_cost', 16, 2)->default(0); //Kolom untuk biaya lembur
        $table->decimal('absence_cost', 16, 2)->default(0); 
        $table->decimal('gross_salary', 16, 2)->default(0); 
        $table->decimal('income_tax', 8, 2)->nullable();
        $table->decimal('net_salary', 8, 2)->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payrolldatas', function (Blueprint $table) {
            $table->dropColumn('income_tax');
            $table->dropColumn('net_salary');
        });
    }
};