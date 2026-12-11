<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * A notification sent (or scheduled) from the admin panel or php artisan push:send.
 *
 * status: scheduled | sending | sent | failed | cancelled
 * options: require_interaction (bool), silent (bool), urgency (very-low|low|normal|high), ttl (seconds), tag (string)
 * actions: up to 2 buttons [{title, url}]
 */
class PushMessage extends Model
{
    public const URGENCIES = ['very-low', 'low', 'normal', 'high'];

    protected $fillable = [
        'title', 'body', 'url', 'target', 'status', 'scheduled_at', 'sent_at',
        'image', 'rich_body', 'actions', 'options', 'error',
        'sent', 'removed', 'failed',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'actions' => 'array',
        'options' => 'array',
    ];

    protected $attributes = [
        'status' => 'sent',
        'target' => 'all',
        'url' => '/',
    ];

    public function deliveries(): HasMany
    {
        return $this->hasMany(PushDelivery::class);
    }

    public function option(string $key, mixed $default = null): mixed
    {
        return ($this->options ?? [])[$key] ?? $default;
    }

    /** Page opened when the notification itself is clicked. */
    public function clickUrl(): string
    {
        return filled($this->rich_body) ? '/m/'.$this->id : ($this->url ?: '/');
    }

    /** JSON the service worker turns into a notification (must stay under ~4 KB). */
    public function payload(): string
    {
        $actions = [];
        foreach (array_slice($this->actions ?? [], 0, 2) as $i => $a) {
            $actions[] = ['action' => 'a'.$i, 'title' => $a['title'], 'url' => $a['url'] ?: '/'];
        }

        return json_encode(array_filter([
            'id' => $this->id,
            'title' => $this->title,
            'body' => $this->body,
            'url' => $this->clickUrl(),
            'icon' => config('webpush.icon'),
            'badge' => config('webpush.badge'),
            'image' => $this->image ?: null,
            'tag' => $this->option('tag') ?: null,
            'requireInteraction' => (bool) $this->option('require_interaction', false),
            'silent' => (bool) $this->option('silent', false),
            'actions' => $actions ?: null,
            'ts' => (int) (($this->sent_at ?? now())->getTimestamp() * 1000),
        ], fn ($v) => $v !== null), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    public function targetLabel(): string
    {
        if (str_starts_with($this->target, 'device:')) {
            return 'Device #'.substr($this->target, 7);
        }

        return [
            'all' => 'All devices', 'mobile' => 'Phones', 'desktop' => 'Computers', 'installed' => 'Chrome shortcut',
        ][$this->target] ?? $this->target;
    }
}
