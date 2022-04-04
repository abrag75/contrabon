<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddNominalTableKontrabon extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('kontrabon', function (Blueprint $table) {
            $table->date('tanggal_bayar2')->nullable();
            $table->date('tanggal_bayar3')->nullable();
            $table->bigInteger('nominal')->nullable();
            $table->bigInteger('nominal2')->nullable();
            $table->bigInteger('nominal3')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
