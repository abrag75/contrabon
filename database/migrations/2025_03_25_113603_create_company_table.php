<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCompanyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('code', 100)->unique();
            $table->string('name', 100);
            $table->longText('area')->nullable();
            $table->string('pic', 100)->nullable();
            $table->string('telp', 20)->nullable();
            $table->longText('note')->nullable();
            $table->integer('top')->unsigned()->default(0);
            $table->integer('isdistributor')->unsigned()->default(0);
            $table->integer('isekspedition')->unsigned()->default(0);
            $table->integer('issupplier')->unsigned()->default(0);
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
        Schema::dropIfExists('companies');
    }
}
