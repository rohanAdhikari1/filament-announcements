<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_logs', function (Blueprint $table): void {
            $table->id();

            // nullOnDelete (not cascade): the audit trail must survive the
            // permanent deletion of the announcement or actor it describes.
            $table->foreignId('announcement_id')
                ->nullable()
                ->constrained('announcements')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            // created, updated, published, scheduled, archived, deleted,
            // restored.
            $table->string('action');
            $table->json('changes')->nullable();

            // Immutable, append-only: a single event timestamp is kept
            // instead of updated_at, and the table carries no soft deletes.
            $table->timestamp('created_at')->useCurrent();

            $table->index(['announcement_id', 'created_at']);
            $table->index('user_id');
            $table->index('action');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_logs');
    }
};
