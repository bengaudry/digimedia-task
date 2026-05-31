<?php

namespace Database\Seeders;

use App\Models\Issue;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = Project::factory()->count(15)->create();

        $projects->each(function (Project $project) {
            Issue::factory()->count(fake()->numberBetween(0, 25))->create(['project_id' => $project->id]);
        });
    }
}
