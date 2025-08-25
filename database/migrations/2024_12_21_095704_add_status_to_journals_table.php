<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToJournalsTable extends Migration
{
    public function up()
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->boolean('status')->default(0)->after('description'); // 0 = unposted, 1 = posted
        });
    }

    public function down()
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->dropColumn('status');
        });
    }
}
