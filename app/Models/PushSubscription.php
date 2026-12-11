<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * One browser (Chrome on a phone or computer) that allowed notifications.
 */
class PushSubscription extends Model
{
    protected $fillable = [
        'endpoint_hash',
        'endpoint',
        'public_key',
        'auth_token',
        'content_encoding',
        'user_agent',
        'platform',
        'os',
        'browser',
        'installed',
        'background',
        'last_seen_at',
        'last_sent_at',
        'last_delivered_at',
    ];

    protected $casts = [
        'installed' => 'boolean',
        'background' => 'boolean',
        'last_seen_at' => 'datetime',
        'last_sent_at' => 'datetime',
        'last_delivered_at' => 'datetime',
    ];

    public function deliveries(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(PushDelivery::class);
    }

    public static function hashEndpoint(string $endpoint): string
    {
        return hash('sha256', $endpoint);
    }

    /**
     * Targets used by the admin panel: all | mobile | desktop | installed | device:<id>
     */
    public static function forTarget(string $target): Builder
    {
        $query = static::query();

        return match (true) {
            $target === 'mobile', $target === 'desktop' => $query->where('platform', $target),
            $target === 'installed' => $query->where('installed', true),
            $target === 'background' => $query->where('background', true),
            str_starts_with($target, 'device:') => $query->whereKey((int) substr($target, 7)),
            default => $query,
        };
    }

    /** "Chrome on Android" style label from the user agent. */
    public static function describeAgent(string $ua): array
    {
        $os = match (true) {
            str_contains($ua, 'Android') => 'Android',
            (bool) preg_match('/iPhone|iPad|iPod/', $ua) => 'iOS',
            str_contains($ua, 'CrOS') => 'ChromeOS',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS X') || str_contains($ua, 'Macintosh') => 'macOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Unknown',
        };

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($ua, 'Firefox/') => 'Firefox',
            str_contains($ua, 'Chrome/') || str_contains($ua, 'CriOS') => 'Chrome',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Browser',
        };

        return ['os' => $os, 'browser' => $browser];
    }
}
