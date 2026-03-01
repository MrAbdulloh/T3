<?php

namespace App\Services;

use App\Jobs\SendsmsJob;
use App\Models\Project;
use App\Models\SmsMessage;
use Illuminate\Pagination\LengthAwarePaginator;

class SmsService
{
    public function queueMessages(Project $project, array $phones, string $message): array
    {
        $results = [];

        foreach ($phones as $phone) {
            $sms = SmsMessage::create([
                'project_id'    => $project->id,
                'phone'         => $phone,
                'message'       => $message,
                'status'        => SmsMessage::STATUS_PENDING,

                'provider_used' => $project->sms_provider,
            ]);

            SendSmsJob::dispatch($sms);

            $results[] = [
                'phone'  => $phone,
                'sms_id' => $sms->id,
                'status' => SmsMessage::STATUS_PENDING,
            ];
        }

        return $results;
    }
    public function getHistory(Project $project, array $filters = [], int $perPage = 20): LengthAwarePaginator
    {
        return $project->smsMessages()
            ->byStatus($filters['status'] ?? null)
            ->byPhone($filters['phone'] ?? null)
            ->dateRange($filters['date_from'] ?? null, $filters['date_to'] ?? null)
            ->latest()
            ->paginate($perPage);
    }

}
