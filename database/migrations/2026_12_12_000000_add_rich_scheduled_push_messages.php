<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('push_messages', function (Blueprint $table) {
            // scheduled | sending | sent | failed | cancelled
            $table->string('status', 16)->default('sent')->index();
            $table->timestamp('scheduled_at')->nullable()->index();
            $table->timestamp('sent_at')->nullable();
            $table->string('image', 500)->nullable();          // big picture: /uploads/push/... or https URL
            $table->text('rich_body')->nullable();              // formatted message page opened on click
            $table->json('actions')->nullable();                // [{title, url}] up to 2 buttons
            $table->json('options')->nullable();                // require_interaction, silent, urgency, ttl, tag
            $table->string('error', 500)->nullable();
        });

        // One row per device per notification: accepted by the push service, shown on the device, clicked
        Schema::create('push_deliveries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('push_message_id')->constrained('push_messages')->cascadeOnDelete();
            $table->foreignId('push_subscription_id')->nullable()->constrained('push_subscriptions')->nullOnDelete();
            $table->string('status', 16)->default('accepted');  // accepted | failed | expired
            $table->string('error', 300)->nullable();
            $table->timestamp('delivered_at')->nullable();      // service worker showed it on the device
            $table->timestamp('clicked_at')->nullable();
            $table->timestamps();
            $table->unique(['push_message_id', 'push_subscription_id']);
        });

        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->timestamp('last_delivered_at')->nullable();
        });

        // Notifications sent before this change: nothing reached a device means it failed
        DB::table('push_messages')->where('sent', 0)->update(['status' => 'failed']);
        DB::table('push_messages')->whereNull('sent_at')->update(['sent_at' => DB::raw('created_at')]);
    }

    public function down(): void
    {
        Schema::table('push_subscriptions', function (Blueprint $table) {
            $table->dropColumn('last_delivered_at');
        });
        Schema::dropIfExists('push_deliveries');
        Schema::table('push_messages', function (Blueprint $table) {
            $table->dropColumn(['status', 'scheduled_at', 'sent_at', 'image', 'rich_body', 'actions', 'options', 'error']);
        });
    }
};
