<?php

namespace App\Http\Controllers;

use App\Http\Requests\HistorySmsRequest;
use App\Http\Requests\SendSmsRequest;
use App\Models\Project;
use App\Models\SmsMessage;
use App\Services\SmsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SmsController extends Controller
{
    public function __construct(
        private readonly SmsService $smsService
    ) {}

    public function send(SendSmsRequest $request): JsonResponse
    {
        $request->validated();
        $project = Project::active()->byApiKey($request->api_key)->first();

        if (!$project) {
            return response()->json([
                'message' => 'API kalit notogri yoki loyiha topilmadi.',
            ], 401);
        }

        $results = $this->smsService->queueMessages(
            project: $project,
            phones: $request->phones,
            message: $request->message,
        );

        return response()->json([
            'message' => count($request->phones) . ' ta SMS navbatga qoyildi.',
            'data'    => $results,
        ], 202);
    }

    public function history(HistorySmsRequest $request): JsonResponse
    {
        $request->validated();

        $project = Project::active()->byApiKey($request->api_key)->firstOrFail();

        if (!$project) {
            return response()->json([
                'message' => 'API kalit noto\'g\'ri.',
            ], 401);
        }

        $messages = $this->smsService->getHistory(
            project: $project,
            filters: $request->only(['status', 'phone', 'date_from', 'date_to']),
            perPage: $request->integer('per_page', 20),
        );

        return response()->json($messages);
    }
    public function show(Request $request, SmsMessage $sms): JsonResponse
    {
        $request->validate([
            'api_key' => ['required', 'string'],
        ]);

        $project = Project::active()->byApiKey($request->api_key)->firstOrFail();

        if (!$project) {
            return response()->json(['message' => 'API kalit notogri.'], 401);
        }

        if ($sms->project_id !== $project->id) {
            return response()->json([
                'message' => 'Bu SMS sizning loyihangizga tegishli emas.',
            ], 403);
        }

        return response()->json(['data' => $sms->load('project:id,name')]);
    }
}
