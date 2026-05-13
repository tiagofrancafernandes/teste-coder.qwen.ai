<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->string('reference_month', 7); // YYYY-MM format
            $table->date('due_date');
            $table->decimal('amount', 10, 2);
            $table->enum('status', ['paid', 'pending', 'overdue', 'canceled'])->default('pending');
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['customer_id', 'status']);
            $table->index('reference_month');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
