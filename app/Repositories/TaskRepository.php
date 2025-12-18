<?php

namespace App\Repositories;

use App\Models\Task;
use Illuminate\Support\Collection;

class TaskRepository
{
    public function all(): Collection
    {
        return Task::with(['project', 'assignedUser'])->get()
            ->map(fn ($task) => $this->map($task));
    }

    public function find(Task $task): array
    {
        $task->load(['project', 'assignedUser']);
        return $this->map($task);
    }

    public function create(array $data): array
    {
        $task = Task::create($data);
        return $this->find($task);
    }

    public function update(Task $task, array $data): array
    {
        $task->update($data);
        return $this->find($task);
    }

    public function delete(Task $task): void
    {
        $task->delete();
    }

    /**
     * MAP RESPONSE (single source of truth)
     */
    protected function map(Task $t): array
    {
        return [
            'id' => $t->id,
            'project_id' => $t->project_id,
            'assigned_to' => $t->assigned_to,
            'title' => $t->title ?? '',
            'description' => $t->description ?? '',
            'status' => $t->status ?? 'todo',
            'priority' => $t->priority ?? 'medium',
            'due_date' => $t->due_date ?? '',
            'project_name' => $t->project?->name ?? '',
            'assigned_name' => $t->assignedUser?->name ?? '',
            'created_at' => $t->created_at,
            'updated_at' => $t->updated_at,
        ];
    }
}
