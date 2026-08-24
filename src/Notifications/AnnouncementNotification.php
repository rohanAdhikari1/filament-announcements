<?php

declare(strict_types=1);

namespace Rohanadhikari\FilamentAnnouncements\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Rohanadhikari\FilamentAnnouncements\Models\Announcement;

final class AnnouncementNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public readonly Announcement $announcement,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(mixed $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(mixed $notifiable): MailMessage
    {
        $mail = (new MailMessage)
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
}
