<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // One row per Chrome browser (phone or computer) that allowed notifications
        Schema::create('push_subscriptions', function (Blueprint $table) {
            $table->id();
            // Endpoints can be long, so uniqueness is enforced on a SHA-256 of the endpoint
            $table->char('endpoint_hash', 64)->unique();
            $table->text('endpoint');
            $table->string('public_key');      // keys.p256dh
            $table->string('auth_token');      // keys.auth
            $table->string('content_encoding', 16)->default('aes128gcm');
            $table->string('user_agent', 512)->nullable();
            $table->string('platform', 16)->default('desktop')->index();   // mobile | desktop
            $table->string('os', 32)->nullable();                          // Android, Windows, macOS, ...
            $table->string('browser', 32)->nullable();                     // Chrome, Edge, ...
            $table->boolean('installed')->default(false)->index();         // opened from a Chrome shortcut / installed app
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamp('last_sent_at')->nullable();
            $table->timestamps();
        });

        // History of notifications sent from the admin panel or push:send
        Schema::create('push_messages', function (Blueprint $table) {
            $table->id();
            $table->string('title', 120);
            $table->string('body', 500);
            $table->string('url', 500)->default('/');
            $table->string('target', 32)->default('all');
            $table->unsignedInteger('sent')->default(0);
            $table->unsignedInteger('removed')->default(0);
            $table->unsignedInteger('failed')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('push_messages');
        Schema::dropIfExists('push_subscriptions');
    }
};
