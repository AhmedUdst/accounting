<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToJournalEntriesTable extends Migration
{
    public function up()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->unsignedBigInteger('cost_center_id')->nullable()->after('credit');
            $table->unsignedBigInteger('activity_id')->nullable()->after('cost_center_id');
            $table->string('related_entity_type')->nullable()->after('activity_id');
            $table->unsignedBigInteger('related_entity_id')->nullable()->after('related_entity_type');

            // Adding foreign key constraints if applicable
            $table->foreign('cost_center_id')->references('id')->on('cost_centers')->onDelete('set null');
            $table->foreign('activity_id')->references('id')->on('activities')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropForeign(['cost_center_id']);
            $table->dropForeign(['activity_id']);
            $table->dropColumn(['cost_center_id', 'activity_id', 'related_entity_type', 'related_entity_id']);
        });
    }
}
