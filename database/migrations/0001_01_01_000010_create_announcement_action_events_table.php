<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_action_events', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnDelete();
            $table->foreignId('action_id')
                ->nullable()
                ->constrained('announcement_actions')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('session_id')->nullable();

            $table->string('event_type');

            $table->json('context')->nullable();
            $table->timestamp('occurred_at')->useCurrent();

            $table->index(['announcement_id', 'event_type', 'occurred_at']);
            $table->index(['announcement_id', 'user_id']);
            $table->index('action_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_action_events');
    }
};
