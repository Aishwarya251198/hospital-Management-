<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMyappointmentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('myappointments', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('specialist');
            $table->string('status');
            $table->string('datetime');
            $table->string('doctorname');
            $table->string('priority');
            $table->string('message');
            $table->string('alternateaddress');
      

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
        Schema::dropIfExists('myappointments');
    }
}
