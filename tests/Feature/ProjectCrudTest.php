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

    public function test_it_rejects_invalid_name_on_create() {
        // no name provided
        $response = $this->from(route('project.create'))
            ->post(route('project.store'), [
                'description' => 'Description of project',
            ]);
        $response->assertRedirect(route('project.create'));
        $response->assertSessionHasErrors(['name']);

        // empty name provided
        $response = $this->from(route('project.create'))
            ->post(route('project.store'), [
                'name' => '',
                'description' => 'Description of project'
            ]);
        $response->assertRedirect(route('project.create'));
        $response->assertSessionHasErrors(['name']);

        // too long name provided
        $response = $this->from(route('project.create'))
            ->post(route('project.store'), [
                'name' => str_repeat('a', 300),
                'description' => 'Description of project'
            ]);
        $response->assertRedirect(route('project.create'));
        $response->assertSessionHasErrors(['name']);
    }

    public function test_it_rejects_invalid_name_on_update() {
        $project = Project::factory()->create();

        // no name provided
        $response = $this->from(route('project.edit', $project->id))
            ->put(route('project.update', $project->id), [
                'project_id' => $project->id,
                'description' => $project->description,
            ]);
        $response->assertRedirect(route('project.edit', $project->id));
        $response->assertSessionHasErrors(['name']);

        // empty name provided
        $response = $this->from(route('project.edit', $project->id))
            ->put(route('project.update', $project->id), [
                'project_id' => $project->id,
                'name' => '',
                'description' => $project->description
            ]);
        $response->assertRedirect(route('project.edit', $project->id));
        $response->assertSessionHasErrors(['name']);

        // too long name provided
        $response = $this->from(route('project.edit', $project->id))
            ->put(route('project.update', $project->id), [
                'project_id' => $project->id,
                'name' => str_repeat('a', 300),
                'description' => $project->description
            ]);
        $response->assertRedirect(route('project.edit', $project->id));
        $response->assertSessionHasErrors(['name']);
    }

    public function test_it_rejects_invalid_description_on_create() {
        // too long description provided
        $response = $this->from(route('project.create'))
            ->post(route('project.store'), [
                'name' => 'Issue 1',
                'description' => str_repeat('a', 70000),
            ]);
        $response->assertRedirect(route('project.create'));
        $response->assertSessionHasErrors(['description']);
    }

    public function test_it_rejects_invalid_description_on_update() {
        $project = Project::factory()->create();

        // too long description provided
        $response = $this->from(route('project.edit', $project->id))
            ->put(route('project.update', $project->id), [
                'name' => 'Issue 1',
                'description' => str_repeat('a', 70000),
            ]);
        $response->assertRedirect(route('project.edit', $project->id));
        $response->assertSessionHasErrors(['description']);
    }
}
