<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Rental contracts
        Schema::create('rental_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 30)->unique();
            $table->foreignId('property_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('monthly_rent', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->decimal('deposit_amount', 15, 2)->default(0);
            $table->boolean('deposit_paid')->default(false);
            $table->tinyInteger('payment_due_day')->default(1); // day of month
            $table->enum('status', ['active', 'expired', 'terminated', 'renewed'])->default('active');
            $table->text('notes')->nullable();
            $table->string('contract_file')->nullable(); // signed PDF
            $table->timestamp('signed_at')->nullable();
            $table->timestamp('terminated_at')->nullable();
            $table->text('termination_reason')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Sales contracts
        Schema::create('sale_contracts', function (Blueprint $table) {
            $table->id();
            $table->string('contract_number', 30)->unique();
            $table->foreignId('property_id')->constrained()->restrictOnDelete();
            $table->foreignId('customer_id')->constrained()->restrictOnDelete();
            $table->foreignId('agent_id')->nullable()->constrained('employees')->nullOnDelete();
            $table->decimal('sale_price', 15, 2);
            $table->string('currency', 3)->default('USD');
            $table->enum('payment_type', ['full', 'installment'])->default('full');
            $table->integer('installment_count')->nullable();
            $table->decimal('down_payment', 15, 2)->default(0);
            $table->date('contract_date');
            $table->date('handover_date')->nullable();
            $table->enum('status', ['active', 'completed', 'cancelled'])->default('active');
            $table->text('notes')->nullable();
            $table->string('contract_file')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        // Sale installment schedule
        Schema::create('sale_installments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sale_contract_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('installment_number');
            $table->decimal('amount', 15, 2);
            $table->date('due_date');
            $table->boolean('is_paid')->default(false);
            $table->date('paid_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sale_installments');
        Schema::dropIfExists('sale_contracts');
        Schema::dropIfExists('rental_contracts');
    }
};
