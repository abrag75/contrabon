<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogActivityinvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_activityinvoice', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_kontrabon')->unsigned()->index();
            $table->foreign('id_kontrabon')->references('id')->on('kontrabon')->onDelete('cascade');
            $table->bigInteger('id_invoice')->unsigned()->index();
            $table->foreign('id_invoice')->references('id')->on('invoices')->onDelete('cascade');
            $table->bigInteger('from');
            $table->bigInteger('to');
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
        Schema::dropIfExists('log_activityinvoice');
    }
}
