<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLabinvestingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('labinvestings', function (Blueprint $table) {
            $table->bigIncrements('id');
             $table->string('expected_date');
             $table->string('testname');
             $table->string('caseid');
             $table->string('lab');
             $table->string('samplecollected');
             $table->string('approvedby');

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
        Schema::dropIfExists('labinvestings');
    }
}
