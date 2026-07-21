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

            // Nullable + nullOnDelete: the event should outlive the action
            // definition it referred to if that action is later removed.
            $table->foreignId('action_id')
                ->nullable()
                ->constrained('announcement_actions')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('session_id')->nullable();

            // clicked, accepted, rejected. Deliberately append-only (no
            // unique constraint) — unlike reads/dismissals, which are a
            // one-time state per recipient, a recipient may legitimately
            // click the same action more than once (e.g. re-downloading
            // a file), and a single announcement can carry several
            // distinct accept/reject-type actions.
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
