<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeUniqueEmailToCompositeUniqueInEmailVendorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('email_vendors', function (Blueprint $table) {
            $table->dropUnique(['email']);
            $table->unique(['supplier', 'email']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('email_vendors', function (Blueprint $table) {
            $table->dropUnique(['supplier', 'email']);
            $table->unique('email');
        });
    }
}
