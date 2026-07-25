<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\TaskHistoryResource;
use App\Models\Task;

class TaskHistoryController extends Controller
{
    public function index(Task $task)
    {
        return TaskHistoryResource::collection(
            $task->histories()
                 ->with('changedBy')
                 ->latest()
                 ->get()
        );
    }
}