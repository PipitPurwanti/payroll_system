<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AbsencesTable extends Migration
{
    public function up()
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('employee_id');
            $table->string('reason_for_absence');
            $table->integer('absence_days');
            $table->decimal('absence_cost', 8, 2)->nullable();
            $table->date('dated');
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('employeedatas')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('absences');
    }
}
