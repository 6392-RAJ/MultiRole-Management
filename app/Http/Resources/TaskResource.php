<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'title'=>$this->title,
            'description'=>$this->description,
            'priority'=>$this->priority,
            'status'=>$this->status,
            'due_date'=>$this->due_date,
            'assigned_to'=>$this->assignee?->name,
            'created_by'=>$this->creator?->name,
            'created_at'=>$this->created_at
        ];
    }
}