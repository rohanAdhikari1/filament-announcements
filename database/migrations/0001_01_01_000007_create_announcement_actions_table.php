<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_actions', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnDelete();

            $table->string('label');
            $table->string('url', 2048)->nullable();

            // visit_url, dismiss, accept, reject, download,
            // livewire_action, filament_action, custom.
            $table->string('action_type');

            // Class@method / action-class reference for livewire_action,
            // filament_action, and custom action types.
            $table->string('handler')->nullable();

            $table->string('color')->nullable();
            $table->string('icon')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('requires_confirmation')->default(false);
            $table->json('meta')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['announcement_id', 'sort_order']);
            $table->index('action_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_actions');
    }
};
