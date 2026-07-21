<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

/**
 * One shared Notification class rather than one per channel — each of our
 * Channel implementations constructs it scoped to exactly the one
 * Laravel notification channel it needs (via $viaChannels), so a
 * "Database" send never accidentally also fires an email.
 */
final class AnnouncementNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * @param  array<int, string>  $viaChannels
     */
    public function __construct(
        public readonly Announcement $announcement,
        private readonly array $viaChannels,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(mixed $notifiable): array
    {
        return $this->viaChannels;
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $mail = (new MailMessage())
            ->subject($this->announcement->title)
            ->line($this->announcement->description ?? $this->announcement->title);

        foreach ($this->announcement->actions as $action) {
            if ($action->url !== null) {
                $mail->action($action->label, $action->url);

                break;
            }
        }

        return $mail;
    }

    /**
     * @return array<string, mixed>
     */
    public function toDatabase(mixed $notifiable): array
    {
        return $this->toArray($notifiable);
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(mixed $notifiable): array
    {
        return [
            'announcement_id' => $this->announcement->id,
            'title' => $this->announcement->title,
            'description' => $this->announcement->description,
            'type' => $this->announcement->type->value,
            'priority' => $this->announcement->priority->value,
        ];
    }
}
