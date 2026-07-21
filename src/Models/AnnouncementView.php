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
 * @property Carbon $viewed_at
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property array<string, mixed>|null $context
 */
final class AnnouncementView extends Model
{
    use HasFactory;
    use ReferencesUserModel;

    protected $table = 'announcement_views';

    /**
     * This table has no updated_at column (and no need for one — it is an
     * append-only impression log), so Eloquent's automatic timestamp
     * management is disabled entirely; viewed_at is set explicitly.
     */
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'user_id',
        'session_id',
        'viewed_at',
        'ip_address',
        'user_agent',
        'context',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'viewed_at' => 'datetime',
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
