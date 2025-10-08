<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class OvertimedatasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('overtimedatas', function (Blueprint $table) {
            $table->id(); // Menambahkan primary key
            $table->unsignedBigInteger('employee_id');
            $table->string('employee_name');
            $table->text('project_description')->nullable();
            $table->integer('overtime_hours');
            $table->decimal('overtime_cost', 16, 2);
            $table->date('dated');
            $table->timestamps();

            // Adding foreign key constraint
            $table->foreign('employee_id')->references('id')->on('employeedatas')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('overtimedatas');
    }
}