<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Rohanadhikari\FilamentAnnouncements\Concerns\BelongsToPanel;
use Rohanadhikari\FilamentAnnouncements\Concerns\BelongsToTenant;
use Rohanadhikari\FilamentAnnouncements\Concerns\FiresLifecycleEvents;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasActions;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasAudience;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasSchedule;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasTracking;
use Rohanadhikari\FilamentAnnouncements\Concerns\HasUuid;
use Rohanadhikari\FilamentAnnouncements\Concerns\ReferencesUserModel;
use Rohanadhikari\FilamentAnnouncements\Enums\Animation;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementType;
use Rohanadhikari\FilamentAnnouncements\Enums\Driver;
use Rohanadhikari\FilamentAnnouncements\Enums\Layout;
use Rohanadhikari\FilamentAnnouncements\Enums\Priority;
use Rohanadhikari\FilamentAnnouncements\Enums\ShowStrategy;
use Rohanadhikari\FilamentAnnouncements\Enums\Status;
use Rohanadhikari\FilamentAnnouncements\Enums\Theme;

/**
 * @property int $id
 * @property string $uuid
 * @property int|null $template_id
 * @property AnnouncementType $type
 * @property Priority $priority
 * @property int $priority_weight
 * @property Status $status
 * @property string $title
 * @property string $slug
 * @property string|null $description
 * @property array<string, mixed>|null $content
 * @property Driver $driver
 * @property string|null $icon
 * @property string|null $color
 * @property Theme|null $theme
 * @property Layout|null $layout
 * @property Animation|null $animation
 * @property string|null $position
 * @property array<int, array{type: string, value: string|null, id: int|null, exclude: bool}>|null $audience
 * @property bool $is_sticky
 * @property bool $is_dismissible
 * @property Carbon|null $publish_at
 * @property Carbon|null $expire_at
 * @property string|null $timezone
 * @property ShowStrategy $show_strategy
 * @property string|null $min_version
 * @property string|null $version
 * @property string|null $panel_id
 * @property string|null $tenant_type
 * @property int|null $tenant_id
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $published_by
 * @property array<string, mixed>|null $meta
 */
final class Announcement extends Model
{
    use BelongsToPanel;
    use BelongsToTenant;
    use FiresLifecycleEvents;
    use HasActions;
    use HasAudience;
    use HasFactory;
    use HasSchedule;
    use HasTracking;
    use HasUuid;
    use ReferencesUserModel;
    use SoftDeletes;

    protected $table = 'announcements';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'template_id',
        'type',
        'priority',
        'priority_weight',
        'status',
        'title',
        'slug',
        'description',
        'content',
        'driver',
        'icon',
        'color',
        'theme',
        'layout',
        'animation',
        'position',
        'audience',
        'is_sticky',
        'is_dismissible',
        'publish_at',
        'expire_at',
        'timezone',
        'show_strategy',
        'min_version',
        'version',
        'panel_id',
        'tenant_type',
        'tenant_id',
        'created_by',
        'updated_by',
        'published_by',
        'meta',
    ];

    /**
     * @return BelongsTo<AnnouncementTemplate, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(AnnouncementTemplate::class);
    }

    /**
     * @return HasMany<AnnouncementAttachment, $this>
     */
    public function attachments(): HasMany
    {
        return $this->hasMany(AnnouncementAttachment::class)->orderBy('sort_order');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(self::userModelClass(), 'created_by');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function updater(): BelongsTo
    {
        return $this->belongsTo(self::userModelClass(), 'updated_by');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(self::userModelClass(), 'published_by');
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AnnouncementType::class,
            'priority' => Priority::class,
            'priority_weight' => 'integer',
            'status' => Status::class,
            'content' => 'array',
            'driver' => Driver::class,
            'theme' => Theme::class,
            'layout' => Layout::class,
            'animation' => Animation::class,
            'is_sticky' => 'boolean',
            'is_dismissible' => 'boolean',
            'publish_at' => 'datetime',
            'expire_at' => 'datetime',
            'show_strategy' => ShowStrategy::class,
            'tenant_id' => 'integer',
            'meta' => 'array',
            'audience' => 'array',
        ];
    }

    protected static function booted(): void
    {
        self::saving(function (self $model): void {
            if ($model->priority instanceof Priority) {
                $model->priority_weight = $model->priority->weight();
            }
        });
    }


    protected function slug(): Attribute
    {
        return Attribute::make(
            set: fn(string $value): string => Str::slug($value),
        );
    }
}
