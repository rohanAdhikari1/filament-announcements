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
 * @property Carbon $read_at
 * @property int|null $reading_time_ms
 * @property array<string, mixed>|null $context
 */
final class AnnouncementRead extends Model
{
    use HasFactory;
    use ReferencesUserModel;

    protected $table = 'announcement_reads';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'user_id',
        'session_id',
        'read_at',
        'reading_time_ms',
        'context',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
            'reading_time_ms' => 'integer',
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
