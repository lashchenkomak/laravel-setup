<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ExternalTaskService
{
    private string $baseUrl =
        'https://jsonplaceholder.typicode.com';

    public function getExternalTasks(): array
    {
        try {
            $response = Http::timeout(5)
                ->get($this->baseUrl . '/todos');

            if ($response->successful()) {
                Log::info(
                    'External API tasks fetched',
                    [
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error(
                    'External API request failed',
                    [
                        'endpoint' => '/todos',
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' =>
                        'Failed to fetch external tasks',
                ];
            }
        } catch (ConnectionException $exception) {
            Log::error(
                'External API connection failed',
                [
                    'endpoint' => '/todos',
                    'message' =>
                        $exception->getMessage(),
                ]
            );

            return [
                'success' => false,
                'status' => 503,
                'error' =>
                    'External API connection failed',
            ];
        }

        return [
            'success' => false,
            'status' => 500,
            'error' => 'Unknown error',
        ];
    }

    public function getExternalTaskById($id): array
    {
        try {
            $response = Http::timeout(5)
                ->get(
                    $this->baseUrl
                    . '/todos/'
                    . $id
                );

            if ($response->successful()) {
                Log::info(
                    'External API task fetched',
                    [
                        'task_id' => $id,
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error(
                    'External API request failed',
                    [
                        'endpoint' =>
                            '/todos/' . $id,
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' =>
                        'External task not found',
                ];
            }
        } catch (ConnectionException $exception) {
            Log::error(
                'External API connection failed',
                [
                    'endpoint' =>
                        '/todos/' . $id,
                    'message' =>
                        $exception->getMessage(),
                ]
            );

            return [
                'success' => false,
                'status' => 503,
                'error' =>
                    'External API connection failed',
            ];
        }

        return [
            'success' => false,
            'status' => 500,
            'error' => 'Unknown error',
        ];
    }

    public function sendTaskData(array $data): array
    {
        try {
            $response = Http::timeout(5)
                ->post(
                    $this->baseUrl . '/todos',
                    [
                        'title' => $data['title'],
                        'completed' =>
                            $data['completed'],
                        'userId' => $data['userId'],
                    ]
                );

            if ($response->successful()) {
                Log::info(
                    'External API task sent',
                    [
                        'status_code' =>
                            $response->status(),
                        'title' => $data['title'],
                    ]
                );

                return [
                    'success' => true,
                    'status' => $response->status(),
                    'data' => $response->json(),
                ];
            }

            if ($response->failed()) {
                Log::error(
                    'External API request failed',
                    [
                        'endpoint' => '/todos',
                        'status_code' =>
                            $response->status(),
                    ]
                );

                return [
                    'success' => false,
                    'status' => $response->status(),
                    'error' =>
                        'Failed to send task',
                ];
            }
        } catch (ConnectionException $exception) {
            Log::error(
                'External API connection failed',
                [
                    'endpoint' => '/todos',
                    'message' =>
                        $exception->getMessage(),
                ]
            );

            return [
                'success' => false,
                'status' => 503,
                'error' =>
                    'External API connection failed',
            ];
        }

        return [
            'success' => false,
            'status' => 500,
            'error' => 'Unknown error',
        ];
    }
}
