<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** One admin sign-in attempt (success or failure). Kept 90 days. */
class AdminLoginAttempt extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['ip', 'user_agent', 'success', 'reason'];

    protected $casts = [
        'success' => 'boolean',
        'created_at' => 'datetime',
    ];

    public static function record(Request $request, bool $success, ?string $reason = null): void
    {
        static::create([
            'ip' => $request->ip(),
            'user_agent' => Str::limit((string) $request->userAgent(), 290, ''),
            'success' => $success,
            'reason' => $reason,
        ]);

        // Housekeeping, now and then
        if (random_int(1, 50) === 1) {
            static::where('created_at', '<', now()->subDays(90))->delete();
        }

        logger()->info('Admin sign-in '.($success ? 'succeeded' : 'failed'), ['ip' => $request->ip(), 'reason' => $reason]);
    }

    public function device(): string
    {
        $a = PushSubscription::describeAgent((string) $this->user_agent);

        return $a['browser'].' on '.$a['os'];
    }
}
