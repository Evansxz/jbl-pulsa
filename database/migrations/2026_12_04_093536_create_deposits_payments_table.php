
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits_payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('deposit_id')
                ->constrained('deposits')
                ->restrictOnDelete()
                ->cascadeOnUpdate();

            $table->enum('payment_method', ['bank_transfer','qris','e_wallet',]);
            $table->decimal('amount', 15, 2);
            $table->string('payment_reference', 100)->nullable();
            $table->string('payment_proof')->nullable();
            $table->enum('status', ['pending','paid','failed','refunded',])->default('pending');
            $table->timestamp('paid_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('deposit_payments');
    }
};
