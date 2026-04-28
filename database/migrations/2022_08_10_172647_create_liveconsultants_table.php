<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLiveconsultantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('liveconsultants', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('opdnumber');
            $table->string('caseid');
            $table->string('appointmentdate');
            $table->string('reference');
            $table->string('consultant');
            $table->string('symptoms');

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
        Schema::dropIfExists('liveconsultants');
    }
}
