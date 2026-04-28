<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePathologyinvdetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pathologyinvdetails', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('patientno');
            $table->string('testname');
            $table->string('reportdays');
            $table->string('price');
            $table->string('tax');
            $table->string('amt');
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
        Schema::dropIfExists('pathologyinvdetails');
    }
}
