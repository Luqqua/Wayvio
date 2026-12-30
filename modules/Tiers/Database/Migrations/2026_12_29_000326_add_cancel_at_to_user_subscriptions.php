<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * The planned end of a cancelled subscription. It can lie after the end of the paid month in expires_at.
     */
    public function up(): void
    {
        if (!Schema::hasColumn('user_subscriptions', 'cancel_at')) {
            Schema::table('user_subscriptions', function (Blueprint $table): void {
                $table->timestamp('cancel_at')->nullable()->after('cancel_at_period_end');
            });
        }

        // A cancellation used to stand here as a change to Free. Now only a smaller plan does, which can start before the end.
        DB::table('user_subscriptions')->where('cancel_at_period_end', true)->update(['pending_tier_id' => null]);
    }

    public function down(): void
    {
        if (Schema::hasColumn('user_subscriptions', 'cancel_at')) {
            Schema::table('user_subscriptions', function (Blueprint $table): void {
                $table->dropColumn('cancel_at');
            });
        }
    }
};
