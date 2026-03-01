<?php

namespace App\Jobs;

use App\Models\SmsMessage;
use App\Services\SmsProviderFactory;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendsmsJob implements ShouldQueue
{
    use Queueable, SerializesModels, InteractsWithQueue;

    public int $tries = 3;
    public int $backoff = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly SmsMessage $sms,
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        Log::info('SendSmsJob -> ', [
            'sms_id'   => $this->sms->id,
            'phone'    => $this->sms->phone,
            'provider' => $this->sms->provider_used,
            'attempt'  => $this->attempts(),
        ]);

        try {
            $provider = SmsProviderFactory::make($this->sms->provider_used);
            $result = $provider->send($this->sms->phone, $this->sms->message);

            if ($result['success']) {
                $this->sms->update([
                    'status'            => SmsMessage::STATUS_SENT,
                    'provider_response' => $result['response'],
                    'sent_at'           => now(),
                ]);

                Log::info('SendSmsJob: Muvaf', [
                    'sms_id' => $this->sms->id,
                    'phone'  => $this->sms->phone,
                ]);
            } else {
                // Provider javob berdi lekin muvaffaqiyatsiz
                // Bu retry qilinadi ($tries = 3)
                $this->sms->update([
                    'status'            => SmsMessage::STATUS_FAILED,
                    'provider_response' => $result['response'],
                ]);

                Log::warning('SendSmsJob: Provider xato qaytardi', [
                    'sms_id'   => $this->sms->id,
                    'response' => $result['response'],
                ]);

                // Agar urinishlar tugagan bo'lsa
                if ($this->attempts() >= $this->tries) {
                    $this->fail(new \RuntimeException('Provider SMSni yubora olmadi'));
                }
            }
        }catch (\InvalidArgumentException $e) {
            // Noto'g'ri provider nomi — retry foydasiz
            Log::error('SendSmsJob: Notogri provider', [
                'sms_id'   => $this->sms->id,
                'provider' => $this->sms->provider_used,
                'error'    => $e->getMessage(),
            ]);

            $this->sms->update([
                'status'            => SmsMessage::STATUS_FAILED,
                'provider_response' => ['error' => $e->getMessage()],
            ]);
            $this->fail($e);

        } catch (\Exception $e) {

            Log::error('SendSmsJob: Kutilmagan xato', [
                'sms_id'  => $this->sms->id,
                'error'   => $e->getMessage(),
                'attempt' => $this->attempts(),
            ]);

            if ($this->attempts() >= $this->tries) {
                $this->sms->update([
                    'status'            => SmsMessage::STATUS_FAILED,
                    'provider_response' => ['error' => $e->getMessage()],
                ]);
            }

            throw $e;
        }
    }
    public function failed(\Throwable $exception): void
    {
        Log::error('SendSmsJob: Barcha retrylar tugadi', [
            'sms_id' => $this->sms->id,
            'phone'  => $this->sms->phone,
            'error'  => $exception->getMessage(),
        ]);
    }
}
