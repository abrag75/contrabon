<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMediaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('media', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_invoice')->unsigned()->index()->nullable();
            $table->foreign('id_invoice')->references('id')->on('invoices')->onDelete('cascade');
            $table->bigInteger('id_kontrabon')->unsigned()->index()->nullable();
            $table->foreign('id_kontrabon')->references('id')->on('kontrabon')->onDelete('cascade');
            $table->string('invoice_upload')->nullable();
            $table->string('pajak_upload')->nullable();
            $table->string('surat_jalan_merah_upload')->nullable();
            $table->string('surat_jalan_hijau_upload')->nullable();
            $table->string('copy_po_upload')->nullable();
            $table->string('surat_jalan_asli_upload')->nullable();
            $table->string('btb_hijau_upload')->nullable();
            $table->string('copy_po_manual_upload')->nullable();
            $table->string('tanda_terima_upload')->nullable();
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
        Schema::dropIfExists('media');
    }
}
