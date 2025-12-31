<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateEmailVendorCcsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('email_vendor_cc', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('email_vendor_id')->unsigned();
            $table->foreign('email_vendor_id')->references('id')->on('email_vendors')->onDelete('cascade');
            $table->string('email');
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
        Schema::dropIfExists('email_vendor_ccs');
    }
}
