<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePathologyinvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pathologyinvoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('pname');
            $table->string('patientno');
            $table->string('tot');
            $table->string('sgst');
            $table->string('cgst');
            $table->string('igst');
            $table->string('gtot');
            $table->string('discount');
            $table->string('adrs');
            $table->string('mblnmbr');
            $table->string('othercharges');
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
        Schema::dropIfExists('pathologyinvoices');
    }
}
