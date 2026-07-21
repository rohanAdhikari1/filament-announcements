<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_reads', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnDelete();

            // cascadeOnDelete: read receipts are personal tracking data and
            // are removed automatically when the owning user is deleted.
            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('session_id')->nullable();

            $table->timestamp('read_at');
            $table->unsignedInteger('reading_time_ms')->nullable();
            $table->json('context')->nullable();

            $table->timestamps();

            $table->unique(['announcement_id', 'user_id']);
            $table->index(['announcement_id', 'session_id']);
            $table->index('read_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_reads');
    }
};
