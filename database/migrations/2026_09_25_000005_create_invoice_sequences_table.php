<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('invoice_sequences')) {
            return;
        }

        Schema::create('invoice_sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('next_sequence')->default(200);
            $table->timestamps();
        });

        DB::table('invoice_sequences')->insert([
            'next_sequence' => 200,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('invoice_sequences');
    }
};
