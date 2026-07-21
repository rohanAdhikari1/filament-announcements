<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_views', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('session_id')->nullable();

            // Append-only impression log: a user may be recorded here many
            // times, so there is deliberately no updated_at/soft-delete
            // overhead on this high-volume table.
            $table->timestamp('viewed_at')->useCurrent();
            $table->ipAddress('ip_address')->nullable();
            $table->string('user_agent', 512)->nullable();
            $table->json('context')->nullable();

            $table->index(['announcement_id', 'viewed_at']);
            $table->index(['announcement_id', 'user_id']);
            $table->index('session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_views');
    }
};
