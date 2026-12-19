<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_transactions', function (Blueprint $table) {

            $table->id();

            $table->foreignId('payment_id')
                ->constrained('payments')
                ->restrictOnDelete();

            $table->enum('payment_method', [
                'cash',
                'bank_transfer'
            ]);

            $table->decimal('amount', 12, 2);

            $table->dateTime('payment_date')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
        });

        // Preserve existing payment records in transaction history.

        DB::table('payments')
            ->where('amount', '>', 0)
            ->orderBy('id')
            ->chunkById(100, function ($payments) {

                foreach ($payments as $payment) {

                    DB::table('payment_transactions')->insert([
                        'payment_id' => $payment->id,
                        'payment_method' => $payment->payment_method,
                        'amount' => $payment->amount,
                        'payment_date' => $payment->payment_date,
                        'notes' => $payment->notes,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                }

            });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_transactions');
    }
};
