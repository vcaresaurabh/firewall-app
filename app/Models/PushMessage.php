<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** A notification sent from the admin panel or php artisan push:send. */
class PushMessage extends Model
{
    protected $fillable = ['title', 'body', 'url', 'target', 'sent', 'removed', 'failed'];
}
