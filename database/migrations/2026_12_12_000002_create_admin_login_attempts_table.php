<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Admin sign-in log: every success and failure, shown in the admin's Security section
        Schema::create('admin_login_attempts', function (Blueprint $table) {
            $table->id();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 300)->nullable();
            $table->boolean('success')->default(false)->index();
            $table->string('reason', 40)->nullable(); // wrong_password, wrong_code, code_reused, locked, logout...
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admin_login_attempts');
    }
};
