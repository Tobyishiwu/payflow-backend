<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {

            $table->id();

            $table->string('reference')->unique();

            $table->foreignId('sender_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();

            $table->foreignId('receiver_account_id')
                ->nullable()
                ->constrained('accounts')
                ->nullOnDelete();

            $table->decimal('amount', 15, 2);

            $table->decimal('fee', 15, 2)
                ->default(0);

            $table->enum('type', [
                'deposit',
                'withdrawal',
                'transfer',
                'bill_payment'
            ]);

            $table->enum('status', [
                'pending',
                'completed',
                'failed'
            ])->default('pending');

            $table->string('description')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
