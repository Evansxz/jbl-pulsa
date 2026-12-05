
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('transaction_id')
                ->constrained('transactions')
                ->restrictOnDelete()
                ->cascadeOnUpdate();
                
            $table->enum('payment_method', ['cash','bank_transfer','qris','e_wallet','wallet',]);
            $table->decimal('amount', 15, 2);
            $table->enum('status', ['pending','paid','failed','refunded',]
                )->default('pending');
            $table->string('payment_reference', 100)->nullable();
            $table->string('payment_provider', 100)->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->json('metadata')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
