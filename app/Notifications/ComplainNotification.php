<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ComplainNotification extends Notification
{
    use Queueable;

    private $message;
    private $complainId;
    private $userCommentId;
    private $commemtId;
    /**
     * Create a new notification instance.
     */
    public function __construct($message,$commemtId,$complainId,$userCommentId)
    {
        $this->message = $message;
        $this->commemtId = $commemtId;
        $this->complainId = $complainId;
        $this->userCommentId = $userCommentId;
    }

    /** 
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the mail representation of the notification.
     */
//    public function toMail(object $notifiable): MailMessage
//    {
//        return (new MailMessage)
//                    ->line('The introduction to the notification.')
//                    ->action('Notification Action', url('/'))
//                    ->line('Thank you for using our application!');
//    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'message'=>$this->message,
            'commemtId'=>$this->commemtId,
            'complainId'=>$this->complainId,
            'userCommentId'=>$this->userCommentId
        ];
    }
}
