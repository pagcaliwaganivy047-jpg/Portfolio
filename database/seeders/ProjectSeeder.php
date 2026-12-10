<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Project::create([
            'title' => 'CraveBox',
            'description' => 'Online dessert shop e-business concept.',
            'category' => 'E-Business',
            'project_url' => 'https://example.com',
        ]);

        Project::create([
            'title' => 'HTML/CSS Portfolio',
            'description' => 'My first static portfolio site.',
            'category' => 'Web',
            'project_url' => null,
        ]);
    }
}
