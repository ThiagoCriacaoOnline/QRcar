<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('assinantes', function (Blueprint $table) {

            // Loja da assinatura
            $table->enum('store', ['google', 'apple'])
                  ->nullable()
                  ->after('plano_id');

            // IDs e tokens
            $table->string('store_subscription_id')
                  ->nullable()
                  ->after('store');

            $table->string('purchase_token')
                  ->nullable()
                  ->after('store_subscription_id');

            $table->string('original_transaction_id')
                  ->nullable()
                  ->after('purchase_token');

            // Status e validade da assinatura
            $table->enum('subscription_status', ['active', 'expired', 'canceled', 'refunded'])
                  ->nullable()
                  ->after('original_transaction_id');

            $table->dateTime('subscription_expires_at')
                  ->nullable()
                  ->after('subscription_status');

            $table->dateTime('last_sync_at')
                  ->nullable()
                  ->after('subscription_expires_at');

            // Trial
            $table->boolean('is_trial')
                  ->default(false)
                  ->after('last_sync_at');

            $table->dateTime('trial_end')
                  ->nullable()
                  ->after('is_trial');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('assinantes', function (Blueprint $table) {
            $table->dropColumn([
                'store',
                'store_subscription_id',
                'purchase_token',
                'original_transaction_id',
                'subscription_status',
                'subscription_expires_at',
                'last_sync_at',
                'is_trial',
                'trial_end'
            ]);
        });
    }
};
