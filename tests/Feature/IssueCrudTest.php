<?php

namespace Tests\Feature;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IssueCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_can_create_issue(): void
    {
        $project = Project::factory()->create();
        $response = $this->post(route('issues.store', $project->id), [
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue'
        ]);

        $response->assertRedirect(route('project.show', $project->id));

        $this->assertDatabaseHas('issues', [
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue'
        ]);
    }

    public function test_it_can_show_project_details_with_issues(): void
    {
        $project = Project::factory()->create();
        $issue1 = Issue::factory()->create([
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue',
        ]);

        $issue2 = Issue::factory()->create([
            'project_id' => $project->id,
            'title' => 'Issue 2',
            'description' => 'Description of issue'
        ]);

        $response = $this->get(route('project.show', $project->id));
        $response->assertStatus(200);

        $response->assertSee($issue1->title);
        $response->assertSee($issue1->description);

        $response->assertSee($issue2->title);
        $response->assertSee($issue2->description);
    }

    public function test_it_can_update_issue(): void
    {
        $project = Project::factory()->create();

        $issue = Issue::factory()->create([
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue'
        ]);

        $response = $this->put(route('issues.update', $issue->id), [
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Updated description of issue',
            'status' => 'closed'
        ]);

        $response->assertRedirect(route('project.show', $project->id));
        $this->assertDatabaseHas('issues', [
            'id' => $issue->id,
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Updated description of issue',
            'status' => 'closed'
        ]);

        $this->assertDatabaseMissing('issues', [
            'id' => $issue->id,
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue',
            'status' => 'open'
        ]);
    }

    public function test_it_can_delete_issue(): void
    {
        $project = Project::factory()->create();
        $issue = Issue::factory()->create([
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue'
        ]);

        $response = $this->delete(route('issues.destroy', $issue->id));
        $response->assertRedirect(route('project.show', $project->id));
        $this->assertDatabaseMissing('issues', [
            'id' => $issue->id,
            'project_id' => $project->id,
            'title' => 'Issue 1',
            'description' => 'Description of issue'
        ]);
    }

    public function test_it_rejects_invalid_title_on_create() {
        $project = Project::factory()->create();

        // no title provided
        $response = $this->from(route('issue.create', $project->id))
            ->post(route('issues.store', $project->id), [
                'project_id' => $project->id,
                'description' => 'Description of issue',
            ]);
        $response->assertRedirect(route('issue.create', $project->id));
        $response->assertSessionHasErrors(['title']);

        // empty title provided
        $response = $this->from(route('issue.create', $project->id))
            ->post(route('issues.store', $project->id), [
            'project_id' => $project->id,
            'title' => '',
            'description' => 'Description of issue'
        ]);
        $response->assertRedirect(route('issue.create', $project->id));
        $response->assertSessionHasErrors(['title']);

        // too long title provided
        $response = $this->from(route('issue.create', $project->id))
            ->post(route('issues.store', $project->id), [
            'project_id' => $project->id,
            'title' => str_repeat('a', 300),
            'description' => 'Description of issue'
        ]);
        $response->assertRedirect(route('issue.create', $project->id));
        $response->assertSessionHasErrors(['title']);
    }

    public function test_it_rejects_invalid_title_on_update() {
        $project = Project::factory()->create();
        $issue = Issue::factory()->create([
            'project_id' => $project->id,
        ]);

        // no title provided
        $response = $this->from(route('issues.edit', $issue->id))
            ->put(route('issues.update', $issue->id), [
                'project_id' => $project->id,
                'description' => $issue->description,
            ]);
        $response->assertRedirect(route('issues.edit', $issue->id));
        $response->assertSessionHasErrors(['title']);

        // empty title provided
        $response = $this->from(route('issues.edit', $issue->id))
            ->put(route('issues.update', $issue->id), [
                'project_id' => $project->id,
                'title' => '',
                'description' => $issue->description
            ]);
        $response->assertRedirect(route('issues.edit', $issue->id));
        $response->assertSessionHasErrors(['title']);

        // too long title provided
        $response = $this->from(route('issues.edit', $issue->id))
            ->put(route('issues.update', $issue->id), [
                'project_id' => $project->id,
                'title' => str_repeat('a', 300),
                'description' => $issue->description
            ]);
        $response->assertRedirect(route('issues.edit', $issue->id));
        $response->assertSessionHasErrors(['title']);
    }

    public function test_it_rejects_invalid_description_on_create() {
        $project = Project::factory()->create();

        // too long description provided
        $response = $this->from(route('issue.create', $project->id))
            ->post(route('issues.store', $project->id), [
                'project_id' => $project->id,
                'title' => 'Issue 1',
                'description' => str_repeat('a', 70000),
            ]);
        $response->assertRedirect(route('issue.create', $project->id));
        $response->assertSessionHasErrors(['description']);
    }

    public function test_it_rejects_invalid_description_on_update() {
        $project = Project::factory()->create();
        $issue = Issue::factory()->create([
            'project_id' => $project->id,
        ]);

        // too long description provided
        $response = $this->from(route('issues.edit', $issue->id))
            ->put(route('issues.update', $issue->id), [
                'project_id' => $project->id,
                'title' => $issue->title,
                'description' => str_repeat('a', 70000)
            ]);
        $response->assertRedirect(route('issues.edit', $issue->id));
        $response->assertSessionHasErrors(['description']);
    }

    public function test_it_rejects_invalid_status_on_update() {
        $project = Project::factory()->create();
        $issue = Issue::factory()->create([
            'project_id' => $project->id,
        ]);

        $response = $this->from(route('issues.edit', $issue->id))
            ->put(route('issues.update', $issue->id), [
                'project_id' => $project->id,
                'title' => $issue->title,
                'description' => $issue->description,
                'status' => 'invalid_status'
            ]);

        $response->assertRedirect(route('issues.edit', $issue->id));
        $response->assertSessionHasErrors(['status']);
    }
}
