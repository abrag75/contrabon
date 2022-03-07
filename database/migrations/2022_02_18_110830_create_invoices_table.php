<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateInvoicesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('id_kontrabon')->unsigned()->index()->nullable();
            $table->foreign('id_kontrabon')->references('id')->on('kontrabon')->onDelete('cascade');
            $table->string('no_invoice');
            $table->integer('divisi_from')->nullable();
            $table->datetime('tgl_from')->nullable();
            $table->integer('divisi_to')->nullable();
            $table->datetime('tgl_to')->nullable();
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
        Schema::dropIfExists('invoices');
    }
}
