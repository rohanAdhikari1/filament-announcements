<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Rohanadhikari\FilamentAnnouncements\Concerns\ReferencesUserModel;
use Rohanadhikari\FilamentAnnouncements\Enums\AnnouncementActionEventType;

/**
 * @property int $id
 * @property int $announcement_id
 * @property int|null $action_id
 * @property int|null $user_id
 * @property string|null $session_id
 * @property AnnouncementActionEventType $event_type
 * @property array<string, mixed>|null $context
 * @property Carbon $occurred_at
 */
final class AnnouncementActionEvent extends Model
{
    use HasFactory;
    use ReferencesUserModel;

    protected $table = 'announcement_action_events';

    /**
     * Append-only log with a single occurred_at column — no created_at or
     * updated_at columns exist, so automatic timestamp management is
     * disabled entirely, same as AnnouncementView.
     */
    public $timestamps = false;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'announcement_id',
        'action_id',
        'user_id',
        'session_id',
        'event_type',
        'context',
        'occurred_at',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'event_type' => AnnouncementActionEventType::class,
            'context' => 'array',
            'occurred_at' => 'datetime',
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
     * @return BelongsTo<AnnouncementAction, $this>
     */
    public function action(): BelongsTo
    {
        return $this->belongsTo(AnnouncementAction::class, 'action_id');
    }

    /**
     * @return BelongsTo<Model, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(static::userModelClass());
    }
}
