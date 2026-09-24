<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_invoice_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('standard_invoice_id')->constrained()->onDelete('cascade');
            $table->string('description', 1000);
            $table->decimal('quantity', 15, 2);
            $table->decimal('rate', 15, 2);
            $table->decimal('amount', 15, 2);
            $table->timestamps();

            $table->index('standard_invoice_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_invoice_items');
    }
};
