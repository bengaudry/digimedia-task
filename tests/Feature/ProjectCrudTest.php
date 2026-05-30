<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Issue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_list_projects(): void {
        $project1 = Project::factory()->create(['name' => 'Project 1']);
        $project2 = Project::factory()->create(['name' => 'Project 2']);

        $response = $this->get(route('project.index'));
        $response->assertOk();
        $response->assertViewIs('projects.index');
        $response->assertSee($project1->name);
        $response->assertSee($project2->name);
    }

    public function test_it_can_show_project_details(): void {
        $project = Project::factory()->create(['name' => 'Project 1']);

        $response = $this->get(route('project.show', $project->id));
        $response->assertOk();
        $response->assertViewIs('projects.show');
        $response->assertSee($project->name);
    }

    public function test_it_can_create_a_project(): void
    {
        $response = $this->post(route('project.store'), [
            'name' => 'Project name',
            'description' => 'Project description',
        ]);

        $response->assertRedirect(route('project.index'));

        $this->assertDatabaseHas('projects', [
            'name' => 'Project name',
            'description' => 'Project description',
        ]);
    }

    public function test_it_can_update_a_project(): void
    {
        $project = Project::factory()->create([
            'name' => 'Project name',
            'description' => 'Project description',
        ]);

        $response = $this->put(route('project.update', $project->id), [
            'name' => 'Project name updated',
            'description' => 'Project description updated',
        ]);

        $response->assertRedirect(route('project.show', $project->id));

        $this->assertDatabaseHas('projects', [
            'name' => 'Project name updated',
            'description' => 'Project description updated',
        ]);

        $this->assertDatabaseMissing('projects', [
            'name' => 'Project name',
            'description' => 'Project description',
        ]);
    }

    public function test_it_can_delete_a_project(): void
    {
        $project = Project::factory()->create();

        $response = $this->delete(route('project.destroy', $project->id));

        $response->assertRedirect(route('project.index'));

        $this->assertDatabaseMissing('projects', [
            'id' => $project->id,
        ]);
    }
}
