<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('protection_sales', function (Blueprint $table) {
            $table->id();
            $table->string('policy_no')->unique();
            $table->foreignId('sale_id')->nullable()->constrained('sales')->nullOnDelete();
            $table->foreignId('sales_person_id')->constrained('sales_people')->cascadeOnDelete();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('customer_name');
            $table->string('customer_company');
            $table->string('plan_name');
            $table->unsignedInteger('coverage_months')->default(24);
            $table->unsignedBigInteger('premium_amount');
            $table->unsignedBigInteger('coverage_limit');
            $table->string('status')->default('active'); // active, pending, claimed
            $table->timestamp('sold_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('protection_sales');
    }
};
