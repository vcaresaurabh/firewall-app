<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One notification to one device: accepted by the push service, then shown (delivered_at) and clicked (clicked_at). */
class PushDelivery extends Model
{
    protected $fillable = ['push_message_id', 'push_subscription_id', 'status', 'error', 'delivered_at', 'clicked_at'];

    protected $casts = [
        'delivered_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    public function message(): BelongsTo
    {
        return $this->belongsTo(PushMessage::class, 'push_message_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(PushSubscription::class, 'push_subscription_id');
    }
}
