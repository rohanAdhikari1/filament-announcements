<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rohanadhikari\FilamentAnnouncements\Enums\ActionType;

/**
 * @property int $id
 * @property int $announcement_id
 * @property string $label
 * @property string|null $url
 * @property ActionType $action_type
 * @property string|null $handler
 * @property string|null $color
 * @property string|null $icon
 * @property int $sort_order
 * @property bool $requires_confirmation
 * @property array<string, mixed>|null $meta
 */
final class AnnouncementAction extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'announcement_actions';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'label',
        'url',
        'action_type',
        'handler',
        'color',
        'icon',
        'sort_order',
        'requires_confirmation',
        'meta',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'action_type' => ActionType::class,
            'sort_order' => 'integer',
            'requires_confirmation' => 'boolean',
            'meta' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Announcement, $this>
     */
    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }
}
