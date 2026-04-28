<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOpdvisitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opdvisits', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('opdnumber');
            $table->string('caseid');
            $table->string('appointmentdate');
            $table->string('reference');
            $table->string('consultant');
            $table->string('symptoms');
            $table->string('previous_medical_issue');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('opdvisits');
    }
}
