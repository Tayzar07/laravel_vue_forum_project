<?php

namespace App\Notifications;

use App\Models\Comment;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CommentNotification extends Notification implements ShouldQueue
{
    use Queueable;
    public $comment;
    /**
     * Create a new notification instance.
     */
    public function __construct(Comment $comment)
    {
        $this->comment = $comment;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'broadcast'];
    }

    /**
     * Get the mail representation of the notification.
     */


    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'thread_id' => $this->comment->thread_id,
            'url' => route('threads.show', [
                'thread' => $this->comment->thread->slug,
                'comment' => $this->comment->id
            ]),
            'comment_id' => $this->comment->id,
            'commenter' => $this->comment->user->name,
            'message' => "{$this->comment->user->name} commented on a thread - {$this->comment->thread->title} "
        ];
    }

    public function toBroadcast($notifiable)
    {
        return new BroadcastMessage([
            'id' => $this->id,
            'type' => get_class($this),
            'data' => [
                'thread_id' => $this->comment->thread_id,
                'url' => route('threads.show', [
                    'thread' => $this->comment->thread->slug,
                    'comment' => $this->comment->id
                ]),
                'comment_id' => $this->comment->id,
                'commenter' => $this->comment->user->name,
                'message' => "{$this->comment->user->name} commented on a thread - {$this->comment->thread->title} ",
            ],
            'read_at' => null,
            'created_at' => now()->toISOString(),
        ]);
    }
}
