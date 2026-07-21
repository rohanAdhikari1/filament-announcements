<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcement_targets', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('announcement_id')
                ->constrained('announcements')
                ->cascadeOnDelete();

            // e.g. user, role, permission, tenant, panel, team,
            // organization, feature_flag, environment, locale, country,
            // timezone, callback. An empty rule set for an announcement
            // means "everyone".
            $table->string('target_type');
            $table->string('target_value')->nullable();
            $table->unsignedBigInteger('target_id')->nullable();
            $table->boolean('is_exclusion')->default(false);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['announcement_id', 'target_type']);
            $table->index(['target_type', 'target_value']);
            $table->index(['target_type', 'target_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcement_targets');
    }
};
