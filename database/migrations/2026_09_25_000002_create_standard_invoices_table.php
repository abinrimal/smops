<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_invoices', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('invoice_sequence')->unique();
            $table->string('invoice_no')->unique();
            $table->date('invoice_date');
            $table->date('due_date')->nullable();
            $table->foreignId('client_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('sub_total', 15, 2);
            $table->decimal('tax_rate', 5, 2)->default(0);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->enum('status', ['due', 'paid', 'partial'])->default('due');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'invoice_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_invoices');
    }
};
