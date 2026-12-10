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
            'title' => 'Portfolio Website',
            'description' => 'A personal website that introduces who I am, my skills, and my goals.',
            'category' => 'HTML, CSS',
            'project_url' => null,
        ]);
        Project::create([
            'title' => 'Inventory Management System',
            'description' => 'A prototype of an inventory management system built with Figma.',
            'category' => 'Figma',
            'project_url' => 'https://www.figma.com/proto/fRusfzBoKH5Ig68Z4PfirD/Untitled?node-id=1-53&starting-point-node-id=1%3A4&t=K7dbE5SEvlKwRVCw-1',
        ]);
        Project::create([
            'title' => 'Library Management System',
            'description' => 'A prototype of a library management system built with Figma.',
            'category' => 'Figma',
            'project_url' => 'https://www.figma.com/proto/Ryka9GqNFvAnNrcf6swbiE/library-prototype?node-id=2-2&starting-point-node-id=2%3A2&t=utuTQcJcHzac9rcC-1',
        ]);
    }
}
