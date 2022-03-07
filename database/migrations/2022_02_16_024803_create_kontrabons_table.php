<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateKontrabonsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('kontrabon', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('no_kontrabon');
            $table->datetime('tanggal');
            $table->string('jenis');
            $table->string('supplier');
            $table->string('jumlah_tagihan');
            $table->date('tanggal_bayar')->nullable();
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
        Schema::dropIfExists('kontrabon');
    }
}
