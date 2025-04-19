<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRasiosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ratioes', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('invoice_id')->unsigned()->index();
            $table->foreign('invoice_id')->references('id')->on('invoices')->onDelete('cascade');
            $table->bigInteger('delivery_id')->unsigned()->index();
            $table->foreign('delivery_id')->references('id')->on('delivery_distributors')->onDelete('cascade');
            $table->string('no_sj', 100)->nullable();
            $table->string('total_invoice')->nullable()->default(0);
            $table->string('weight')->nullable()->default(0);
            $table->bigInteger('bill_total')->nullable()->default(0);
            $table->string('cost_ratio')->nullable()->default(0);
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
        Schema::dropIfExists('ratioes');
    }
}
