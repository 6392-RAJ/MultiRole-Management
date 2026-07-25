<?php

namespace App\Notifications;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;

class TaskStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected Task $task;

    public function __construct(Task $task)
    {
        $this->task = $task;
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Task Status Updated')
            ->greeting('Hello '.$notifiable->name)
            ->line('Your task status has been updated.')
            ->line('Task: '.$this->task->title)
            ->line('New Status: '.$this->task->status)
            ->line('Due Date: '.$this->task->due_date)
            ->action('View Task', url('/'))
            ->line('Thank you for using our Task Management System.');
    }
}