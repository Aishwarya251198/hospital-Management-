<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateOpdoverviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('opdoverviews', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('alergies');
            $table->string('alergies_des');
            $table->string('finding');
            $table->string('finding_des');
            $table->string('symptoms');
            $table->string('symptoms_des');
          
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
        Schema::dropIfExists('opdoverviews');
    }
}
