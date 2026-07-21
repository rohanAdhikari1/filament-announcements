<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Rohanadhikari\FilamentAnnouncements\Enums\TargetType;

/**
 * @property int $id
 * @property int $announcement_id
 * @property TargetType $target_type
 * @property string|null $target_value
 * @property int|null $target_id
 * @property bool $is_exclusion
 */
final class AnnouncementTarget extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $table = 'announcement_targets';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'target_type',
        'target_value',
        'target_id',
        'is_exclusion',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_type' => TargetType::class,
            'is_exclusion' => 'boolean',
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
