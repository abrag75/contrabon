<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdditionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('addition', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_kontrabon')->unsigned()->index();
            $table->foreign('id_kontrabon')->references('id')->on('kontrabon')->onDelete('cascade');
            $table->longText('keterangan');
            $table->bigInteger('nominal_addition')->default(0);
            $table->string('nik')->index();
            $table->foreign('nik')->references('nik')->on('users')->onDelete('cascade');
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
        Schema::dropIfExists('addition');
    }
}
