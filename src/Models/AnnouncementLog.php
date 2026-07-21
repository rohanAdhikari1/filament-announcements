<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Rohanadhikari\FilamentAnnouncements\Concerns\ReferencesUserModel;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementLogAction;

/**
 * @property int $id
 * @property int|null $announcement_id
 * @property int|null $user_id
 * @property AnnouncementLogAction $action
 * @property array<string, mixed>|null $changes
 * @property Carbon $created_at
 */
final class AnnouncementLog extends Model
{
    use HasFactory;
    use ReferencesUserModel;

    protected $table = 'announcement_logs';

    /**
     * This table carries created_at only (an immutable audit trail has no
     * "updated" state), so Eloquent's automatic updated_at management is
     * disabled while created_at continues to be set automatically.
     */
    const UPDATED_AT = null;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'user_id',
        'action',
        'changes',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'action' => AnnouncementLogAction::class,
            'changes' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Announcement, $this>
     */
    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(static::userModelClass());
    }
}
