<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTableSmis extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('smis', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_kontrabon')->unsigned()->index();
            $table->foreign('id_kontrabon')->references('id')->on('kontrabon')->onDelete('cascade');
            $table->longText('idsmis');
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
        Schema::dropIfExists('smis');
    }
}
