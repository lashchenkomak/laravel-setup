<?php

namespace App\Console\Commands;

use App\Events\TaskCreated;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Console\Command;

class CreateTaskInteractive extends Command
{
    protected $signature = 'tasks:create-interactive';

    protected $description = 'Create a task interactively';

    public function handle(): int
    {
        $title = $this->ask('Task title');

        $description = $this->ask(
            'Task description'
        );

        $projectId = $this->ask(
            'Project ID'
        );

        $project = Project::find($projectId);

        if (!$project) {
            $this->warn('Project not found.');

            return self::FAILURE;
        }

        $dueDate = $this->ask(
            'Deadline (YYYY-MM-DD, leave empty for none)'
        );

        $assignedTo = $this->ask(
            'Assignee user ID (leave empty for none)'
        );

        if (
            $assignedTo !== null
            && $assignedTo !== ''
            && !User::whereKey($assignedTo)->exists()
        ) {
            $this->warn('User not found.');

            return self::FAILURE;
        }

        $status = $this->choice(
            'Choose task status',
            [
                'new',
                'in_progress',
                'done',
            ],
            0
        );

        $this->newLine();

        $this->table(
            ['Field', 'Value'],
            [
                ['Title', $title],
                ['Description', $description ?: '-'],
                ['Project ID', $project->id],
                ['Status', $status],
                ['Deadline', $dueDate ?: '-'],
                ['Assignee', $assignedTo ?: '-'],
            ]
        );

        if (!$this->confirm('Save this task?', true)) {
            $this->warn('Task creation cancelled.');

            return self::SUCCESS;
        }

        $task = Task::create([
            'title' => $title,

            'description' =>
                $description ?: null,

            'status' => $status,

            'project_id' =>
                $project->id,

            'author_id' =>
                $project->user_id,

            'assigned_to' =>
                $assignedTo
                    ? (int) $assignedTo
                    : null,

            'due_date' =>
                $dueDate ?: null,
        ]);

        TaskCreated::dispatch($task);

        $this->info(
            'Task created successfully. ID: '
            . $task->id
        );

        return self::SUCCESS;
    }
}
