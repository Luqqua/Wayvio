<?php

namespace Modules\Billing\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class BillingNotificationOutbox extends Model
{
    /** Sending takes seconds. After this time the process that started it is gone, for example after a restart. */
    private const INTERRUPTED_AFTER_MINUTES = 15;

    protected $table = 'billing_notification_outbox';

    protected $fillable = [
        'user_id',
        'email',
        'template_key',
        'dedupe_key',
        'source_event_id',
        'source_event_type',
        'payload',
        'status',
        'attempt_count',
        'scheduled_for',
        'sent_at',
        'failed_at',
        'last_error',
    ];

    protected $casts = [
        'payload' => 'array',
        'scheduled_for' => 'datetime',
        'sent_at' => 'datetime',
        'failed_at' => 'datetime',
    ];

    /**
     * Mails that nobody is sending right now. One that was interrupted may arrive twice, that is better than never.
     */
    public function scopeReadyToSend(Builder $query): Builder
    {
        return $query->where(fn (Builder $query) => $query
            ->whereIn('status', ['pending', 'failed'])
            ->orWhere(fn (Builder $query) => $query
                ->where('status', 'processing')
                ->where('updated_at', '<', now()->subMinutes(self::INTERRUPTED_AFTER_MINUTES))));
    }
}
