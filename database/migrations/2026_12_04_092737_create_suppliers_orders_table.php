
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers_orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_detail_id')
                ->constrained('transactions_details')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('supplier_id')
                ->constrained('suppliers')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->foreignId('supplier_product_id')
                ->constrained('suppliers_products')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->string('supplier_order_number', 100)->nullable();
            $table->enum('status', ['pending','processing','success','failed',]
                )->default('pending');
            $table->unsignedTinyInteger('attempt')->default(1);
            $table->json('request_payload')->nullable();
            $table->json('response_payload')->nullable();
            $table->text('response_message')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamp('completed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supplier_orders');
    }
};
