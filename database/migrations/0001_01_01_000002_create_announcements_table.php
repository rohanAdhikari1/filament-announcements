<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('announcements', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();

            $table->foreignId('template_id')
                ->nullable()
                ->constrained('announcement_templates')
                ->nullOnDelete();

            $table->string('type')->index();
            $table->string('priority')->index();

            // Denormalized numeric weight resolved from the priority enum
            // at write-time, so priority ordering never needs a CASE
            // expression on the hot read path.
            $table->unsignedTinyInteger('priority_weight')->default(0);

            $table->string('status')->index();

            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->json('content')->nullable();

            $table->string('driver')->default('banner');
            $table->string('icon')->nullable();
            $table->string('color')->nullable();
            $table->boolean('is_sticky')->default(false);
            $table->boolean('is_dismissible')->default(true);

            $table->timestamp('publish_at')->nullable();
            $table->timestamp('expire_at')->nullable();
            $table->string('timezone')->nullable();
            $table->string('show_strategy')->default('always');
            $table->string('min_version')->nullable();

            $table->string('panel_id')->nullable();

            // Deliberately not nullableMorphs(): its auto-generated index
            // would only duplicate the leftmost prefix of the composite
            // unique index defined below.
            $table->string('tenant_type')->nullable();
            $table->unsignedBigInteger('tenant_id')->nullable();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('updated_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->foreignId('published_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->json('meta')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tenant_type', 'tenant_id', 'slug']);
            $table->index(['status', 'publish_at', 'expire_at']);
            $table->index(['status', 'priority_weight']);
            $table->index('panel_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};
