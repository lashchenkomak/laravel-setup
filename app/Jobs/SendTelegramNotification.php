<?php

namespace App\Jobs;

use App\Models\Task;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SendTelegramNotification implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public function __construct(
        public Task $task
    ) {
    }

    public function handle(): void
    {
        $this->task->loadMissing('assignee');

        $token = config('services.telegram.bot_token');
        $chatId = config('services.telegram.chat_id');

        $assigneeName =
            $this->task->assignee?->name
            ?? 'Not assigned';

        $deadline =
            $this->task->due_date
            ?? 'No deadline';

        $text =
            "<b>New task created</b>\n"
            . "<b>Title:</b> "
            . e($this->task->title)
            . "\n"
            . "<b>Status:</b> "
            . e($this->task->status)
            . "\n"
            . "<b>Assignee:</b> "
            . e($assigneeName)
            . "\n"
            . "<b>Deadline:</b> "
            . e($deadline);

        try {
            $response = Http::timeout(5)->post(
                "https://api.telegram.org/bot{$token}/sendMessage",
                [
                    'chat_id' => $chatId,
                    'text' => $text,
                    'parse_mode' => 'HTML',
                ]
            );

            if ($response->successful()) {
                Log::info(
                    'Telegram notification sent',
                    [
                        'task_id' => $this->task->id,
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return;
            }

            Log::error(
                'Telegram notification failed',
                [
                    'task_id' => $this->task->id,
                    'status_code' =>
                        $response->status(),
                    'response' =>
                        $response->body(),
                ]
            );

        } catch (ConnectionException $exception) {

            Log::error(
                'Telegram connection failed',
                [
                    'task_id' => $this->task->id,
                    'message' =>
                        $exception->getMessage(),
                ]
            );

            throw $exception;
        }
    }

    public function failed(
        ?Throwable $exception
    ): void {
        Log::error(
            'Telegram job permanently failed',
            [
                'task_id' => $this->task->id,
                'message' =>
                    $exception?->getMessage(),
            ]
        );
    }
}
