<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('user_subscriptions')) {
            return;
        }

        Schema::table('user_subscriptions', function (Blueprint $table): void {
            if (!Schema::hasColumn('user_subscriptions', 'last_cancellation_notification_key')) {
                $table->string('last_cancellation_notification_key', 191)
                    ->nullable()
                    ->after('pending_hub_slots_included');
            }

            if (!Schema::hasColumn('user_subscriptions', 'last_cancellation_reverted_notification_key')) {
                $table->string('last_cancellation_reverted_notification_key', 191)
                    ->nullable()
                    ->after('last_cancellation_notification_key');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('user_subscriptions')) {
            return;
        }

        Schema::table('user_subscriptions', function (Blueprint $table): void {
            foreach ([
                'last_cancellation_reverted_notification_key',
                'last_cancellation_notification_key',
            ] as $column) {
                if (Schema::hasColumn('user_subscriptions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
