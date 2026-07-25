<?php

namespace App\Observers;

use App\Models\Task;
use App\Models\TaskHistory;
use App\Events\TaskStatusChanged;
use App\Notifications\TaskStatusNotification;
use Illuminate\Support\Facades\Log;

class TaskObserver
{
    /**
     * Handle the Task "created" event.
     */
    public function created(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "updated" event.
     */
    public function updated(Task $task): void
{
    Log::info('Observer Triggered');

    if ($task->wasChanged('status')) {

        Log::info('Status Changed');

        TaskHistory::create([
            'task_id'     => $task->id,
            'old_status'  => $task->getOriginal('status'),
            'new_status'  => $task->status,
            'changed_by'  => auth()->id(),
            'changed_at'  => now(),
        ]);

        Log::info('History Created');

        if ($task->assignee) {

            Log::info('Sending Notification');

            $task->assignee->notify(
                new TaskStatusNotification($task)
            );
        }
    }
}

    /**
     * Handle the Task "deleted" event.
     */
    public function deleted(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "restored" event.
     */
    public function restored(Task $task): void
    {
        //
    }

    /**
     * Handle the Task "force deleted" event.
     */
    public function forceDeleted(Task $task): void
    {
        //
    }
}
