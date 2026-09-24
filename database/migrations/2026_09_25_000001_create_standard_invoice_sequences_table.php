<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_invoice_sequences', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('next_sequence')->default(200);
            $table->timestamps();
        });

        DB::table('standard_invoice_sequences')->insert([
            'next_sequence' => 200,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_invoice_sequences');
    }
};
