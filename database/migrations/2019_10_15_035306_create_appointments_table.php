<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use phpDocumentor\Reflection\Types\Nullable;

class CreateAppointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('appointments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->timestamps();
            $table->integer('patient_id')->nullable()->unsigned();
            $table->integer('doctor_id');
            $table->integer('number');
            $table->string('doctor');
            $table->integer('drchrg');
            $table->string('height');
            $table->string('weight');
            $table->string('bp');
            $table->string('temprature');
            $table->string('symptoms');
            $table->integer('date');
            $table->char('admit',3)->default("NO");
            $table->char('completed',3)->default("NO");
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('appointments');
    }
}
