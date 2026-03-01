<?php

namespace Tests\Feature;

use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ProjectControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_can_get_list_of_projects(): void
    {
        Project::factory()->count(3)->create();

        $response = $this->getJson('/api/projects');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data',
                'current_page',
                'total',
                'per_page',
            ]);
    }

    public function test_returns_empty_when_no_projects(): void
    {
        $response = $this->getJson('/api/projects');

        $response->assertStatus(200)
            ->assertJsonPath('total', 0);
    }

    public function test_can_create_project_with_valid_data(): void
    {
        $data = [
            'name'         => 'Test Loyiha',
            'description'  => 'Test tavsif',
            'sms_provider' => 'mock',
            'is_active'    => true,

        ];

        $response = $this->postJson('/api/projects', $data);
        $response->assertStatus(201)
            ->assertJsonPath('data.name', 'Test Loyiha')
            ->assertJsonPath('data.sms_provider', 'mock')
            ->assertJsonStructure([
                'message',
                'data' => ['id', 'name', 'api_key', 'sms_provider', 'is_active'],
            ]);

        $this->assertDatabaseHas('projects', [
            'name'         => 'Test Loyiha',
            'sms_provider' => 'mock',
            'is_active'    => true,
        ]);
    }

    public function test_api_key_is_automatically_generated(): void
    {
        $response = $this->postJson('/api/projects', [
            'name'         => 'Test',
            'sms_provider' => 'mock',
            'description'  => 'Test tavsif',
            'is_active'    => true,
        ]);

        $response->assertStatus(201);
        $apiKey = $response->json('data.api_key');

        $this->assertNotNull($apiKey);
        $this->assertMatchesRegularExpression(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/',
            $apiKey
        );
    }

    public function test_each_project_gets_unique_api_key(): void
    {
        $this->withoutExceptionHandling();
        $response1 = $this->postJson('/api/projects', ['name' => 'P1', 'sms_provider' => 'mock', 'is_active' => true, 'description' => 'P1']);
        $response2 = $this->postJson('/api/projects', ['name' => 'P2', 'sms_provider' => 'mock', 'is_active' => true, 'description' => 'P1']);

        $this->assertNotEquals(
            $response1->json('data.api_key'),
            $response2->json('data.api_key')
        );
    }

    public function test_cannot_create_project_without_name(): void
    {
        $response = $this->postJson('/api/projects', [
            'sms_provider' => 'mock',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name']);
    }

    public function test_cannot_create_project_with_invalid_provider(): void
    {
        $response = $this->postJson('/api/projects', [
            'name'         => 'Test',
            'sms_provider' => 'noto_gri_provider',
            'description'  => 'Test tavsif',
            'is_active'    => true,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['sms_provider']);
    }

    public function test_can_get_single_project(): void
    {
        $this->withoutExceptionHandling();
        $project = Project::factory()->create();

        $response = $this->getJson("/api/projects/{$project->id}");

        $response->assertStatus(200)
            ->assertJsonPath('data.id', $project->id)
            ->assertJsonPath('data.name', $project->name);
    }

    public function test_can_update_project_provider(): void
    {
        $this->withoutExceptionHandling();
        $project = Project::factory()->create(['sms_provider' => 'mock']);

        $response = $this->putJson("/api/projects/{$project->id}", [
            'name' =>'12asd4124',
            'description' =>'Test tavsif',
            'sms_provider' => 'eskiz',
            'is_active' => true,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.sms_provider', 'eskiz');

        $this->assertDatabaseHas('projects', [
            'name' =>'12asd4124',
            'description' =>'Test tavsif',
            'id'           => $project->id,
            'sms_provider' => 'eskiz',
            'is_active' => true,
        ]);
    }
    public function test_can_delete_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->deleteJson("/api/projects/{$project->id}");

        $response->assertStatus(200);

        $this->assertDatabaseHas('projects', [
            'id'        => $project->id,
            'is_active' => false,
        ]);
    }
}
