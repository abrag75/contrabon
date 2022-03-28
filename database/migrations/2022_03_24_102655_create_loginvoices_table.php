<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLoginvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('loginvoice', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_invoice')->unsigned()->index();
            $table->foreign('id_invoice')->references('id')->on('invoices')->onDelete('cascade');
            $table->bigInteger('id_divisi');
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
        Schema::dropIfExists('loginvoice');
    }
}
