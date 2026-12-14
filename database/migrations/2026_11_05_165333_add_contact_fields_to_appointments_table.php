<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Adds direct contact fields to appointments so we can book
     * appointments for walk-in customers without a customer record.
     */
    public function up(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            // Make customer_id nullable (appointment might be for a walk-in)
            $table->foreignId('customer_id')->nullable()->change();

            // Add optional agent_id via employees table (rename from agent_id if exists)
            // Add direct contact fields
            $table->string('customer_name', 200)->nullable()->after('customer_id');
            $table->string('customer_phone', 50)->nullable()->after('customer_name');
            $table->string('customer_email', 200)->nullable()->after('customer_phone');
            $table->foreignId('employee_id')->nullable()->after('customer_email')
                  ->constrained('employees')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('appointments', function (Blueprint $table) {
            $table->dropForeign(['employee_id']);
            $table->dropColumn(['customer_name', 'customer_phone', 'customer_email', 'employee_id']);
            $table->foreignId('customer_id')->nullable(false)->change();
        });
    }
};
