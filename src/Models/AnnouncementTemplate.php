<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasUuid;
use Rohanadhikari\FilamentAnnouncements\Concerns\ReferencesUserModel;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;

/**
 * @property int $id
 * @property string $uuid
 * @property string $name
 * @property string $slug
 * @property string|null $description
 * @property AnnouncementType|null $type
 * @property Priority|null $priority
 * @property Driver|null $driver
 * @property array<string, mixed>|null $content
 * @property bool $is_active
 * @property int|null $created_by
 */
final class AnnouncementTemplate extends Model
{
    use HasFactory;
    use HasUuid;
    use ReferencesUserModel;
    use SoftDeletes;

    protected $table = 'announcement_templates';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'slug',
        'description',
        'type',
        'priority',
        'driver',
        'content',
        'is_active',
        'created_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AnnouncementType::class,
            'priority' => Priority::class,
            'driver' => Driver::class,
            'content' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn (string $value): string => Str::slug($value),
        );
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(static::userModelClass(), 'created_by');
    }

    /**
     * @return HasMany<Announcement, $this>
     */
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'template_id');
    }
}
