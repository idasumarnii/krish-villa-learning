<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE payments
            MODIFY COLUMN payment_status
            ENUM('unpaid', 'partially_paid', 'paid')
            NOT NULL DEFAULT 'unpaid'
        ");
    }

    public function down(): void
    {
        if (DB::table('payments')
            ->where('payment_status', 'partially_paid')
            ->exists()) {

            throw new \RuntimeException(
                'Cannot rollback while partial payments exist.'
            );
        }

        DB::statement("
            ALTER TABLE payments
            MODIFY COLUMN payment_status
            ENUM('unpaid', 'paid')
            NOT NULL DEFAULT 'unpaid'
        ");
    }
};
