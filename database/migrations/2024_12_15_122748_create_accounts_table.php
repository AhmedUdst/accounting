<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('accounts', function (Blueprint $table) {
    $table->id();
    $table->string('name');
    $table->enum('type', [
        'Current Asset',
        'Fixed Asset',
        'Current Liability',
        'Non-current Liability',
        'Equity',
        'Revenue',
        'Cost of Revenue',
        'Expense'
    ]);
    $table->string('code')->unique();
    $table->unsignedBigInteger('parent_id')->nullable();
    $table->boolean('active')->default(true); // New column for active status
    $table->timestamps();

    // Optional: if you want a foreign key relationship for parent_id
    // $table->foreign('parent_id')->references('id')->on('accounts')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts');
    }
};
