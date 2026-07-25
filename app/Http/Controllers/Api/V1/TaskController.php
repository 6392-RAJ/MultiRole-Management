<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\Response;

class TaskController extends Controller
{
    protected $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return TaskResource::collection(
            $this->service->getAllTasks()
        );
    }

    public function store(StoreTaskRequest $request)
    {
         $this->authorize('create', Task::class);
        $data = $request->validated();
        $data['created_by'] = auth()->id();

        $task = $this->service->createTask($data);

        return new TaskResource($task);
    }

    public function show(Task $task)
    {
         $this->authorize('view', $task);

        return new TaskResource($task);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
         $this->authorize('update', $task);
        $task = $this->service->updateTask($task, $request->validated());

        return new TaskResource($task);
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);
        $this->service->deleteTask($task);

        return response()->json([
            'message' => 'Task deleted successfully.'
        ], Response::HTTP_OK);
    }
}