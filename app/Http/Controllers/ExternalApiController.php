<?php

namespace App\Http\Controllers;

use App\Services\ExternalTaskService;
use Illuminate\Http\Request;

class ExternalApiController extends Controller
{
    public function __construct(
        private ExternalTaskService $externalTaskService
    ) {
    }

    public function index()
    {
        $result =
            $this->externalTaskService
                ->getExternalTasks();

        return response()->json(
            $result,
            $result['success']
                ? 200
                : $result['status']
        );
    }

    public function show($id)
    {
        $result =
            $this->externalTaskService
                ->getExternalTaskById($id);

        return response()->json(
            $result,
            $result['success']
                ? 200
                : $result['status']
        );
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => [
                'required',
                'string',
                'max:255',
            ],

            'completed' => [
                'required',
                'boolean',
            ],

            'userId' => [
                'required',
                'integer',
            ],
        ]);

        $result =
            $this->externalTaskService
                ->sendTaskData($data);

        return response()->json(
            $result,
            $result['success']
                ? 201
                : $result['status']
        );
    }
}
