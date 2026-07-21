<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Rohanadhikari\FilamentAnnouncements\Concerns\ReferencesUserModel;

/**
 * @property int $id
 * @property int $announcement_id
 * @property int|null $user_id
 * @property string|null $session_id
 * @property Carbon $dismissed_at
 * @property string|null $reason
 * @property array<string, mixed>|null $context
 */
final class AnnouncementDismissal extends Model
{
    use HasFactory;
    use ReferencesUserModel;

    protected $table = 'announcement_dismissals';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'user_id',
        'session_id',
        'dismissed_at',
        'reason',
        'context',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'dismissed_at' => 'datetime',
            'context' => 'array',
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
