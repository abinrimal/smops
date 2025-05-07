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
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->string('name')->after('description')->nullable();
            $table->date('date')->after('name')->nullable();
            $table->time('start_time')->after('date')->nullable();
            $table->time('end_time')->after('start_time')->nullable();
            $table->renameColumn('quantity', 'total_hours');
        });
    }
    
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('invoice_items', function (Blueprint $table) {
            $table->dropColumn(['name', 'date', 'start_time', 'end_time']);
            $table->renameColumn('total_hours', 'quantity');
        });
    }
};
