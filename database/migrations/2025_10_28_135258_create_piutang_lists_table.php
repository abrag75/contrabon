<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePiutangListsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('piutang_lists', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('uid', 100)->unique();
            $table->string('companyidgroup', 100)->nullable();
            $table->string('companyid', 100)->nullable();
            $table->string('company', 100)->nullable();
            $table->longText('area')->nullable();
            $table->bigInteger('arno')->unsigned()->default(0);
            $table->string('invoiceno', 100)->nullable();
            $table->date('ardate')->nullable();
            $table->date('duedate')->nullable();
            $table->bigInteger('aramount')->unsigned()->default(0);
            $table->bigInteger('amount')->unsigned()->default(0);
            $table->integer('status')->unsigned()->default(0);
            $table->integer('isemail')->unsigned()->default(0);
            $table->integer('isblacklist')->unsigned()->default(0);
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
        Schema::dropIfExists('piutang_lists');
    }
}
