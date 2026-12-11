<?php

namespace App\Http\Controllers;

use App\Models\PushMessage;
use App\Support\PushMarkup;

/**
 * /m/{id}: the formatted "rich message" a notification opens when it has one.
 */
class PushMessageController extends Controller
{
    public function show(PushMessage $message)
    {
        // Only notifications that were actually sent and carry a rich message
        if ($message->status !== 'sent' || blank($message->rich_body)) {
            abort(404);
        }

        return response()
            ->view('push-message', [
                'message' => $message,
                'html' => PushMarkup::render($message->rich_body),
            ])
            ->header('X-Robots-Tag', 'noindex');
    }
}
