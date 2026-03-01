<?php

namespace Tests\Feature;

use App\Jobs\SendsmsJob;
use App\Models\Project;
use App\Models\SmsMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;

use Tests\TestCase;

class SmsControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_send_sms_with_valid_api_key(): void
    {

        Queue::fake();
        $project = Project::factory()->create(['sms_provider' => 'mock', 'is_active' => true]);

        $response = $this->postJson('/api/sms/send', [
            'api_key' => $project->api_key,
            'phones' => ['+998901234567'],
            'message' => 'asdfqwgqwegwqeg',
        ]);

        $response->assertStatus(202)
            ->assertJsonStructure([
                'message',
                'data' => [['phone', 'sms_id', 'status']],
            ]);
        Queue::assertPushed(SendSmsJob::class, 1);

        $this->assertDatabaseHas('sms_messages', [
            'project_id'    => $project->id,
            'phone'         => '+998901234567',
            'message'       => 'asdfqwgqwegwqeg',
            'status'        => 'pending',
            'provider_used' => 'mock',
        ]);
    }

    public function test_sends_to_multiple_phones(): void
    {
        Queue::fake();

        $project = Project::factory()->create(['sms_provider' => 'mock', 'is_active' => true]);
        $phones  = ['+998901234567', '+998901234568', '+998901234569'];

        $response = $this->postJson('/api/sms/send', [
            'api_key' => $project->api_key,
            'phones'  => $phones,
            'message' => 'asdfgqgwqhqwewe',
        ]);

        $response->assertStatus(202);


        Queue::assertPushed(SendSmsJob::class, count($phones));

        $this->assertDatabaseCount('sms_messages', count($phones));
    }

    public function test_returns_401_with_invalid_api_key(): void
    {
        $this->withoutExceptionHandling();
        Queue::fake();

        $response = $this->postJson('/api/sms/send', [
            'api_key' => 'noto-gri-kalit-xyz-123',
            'phones'  => ['+998901234567'],
            'message' => 'asdfgqgwqhqwewe',
        ]);

        $response->assertStatus(401);
        Queue::assertNothingPushed();

        $this->assertDatabaseEmpty('sms_messages');
    }

    public function test_returns_422_with_invalid_phone_format(): void
    {
        Queue::fake();

        $project = Project::factory()->create(['sms_provider' => 'mock', 'is_active' => true]);

        $response = $this->postJson('/api/sms/send', [
            'api_key' => $project->api_key,
            'phones'  => ['1234567890'],
            'message' => 'Test',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['phones.0']);

        Queue::assertNothingPushed();
    }


}
