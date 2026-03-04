<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Profile;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Education;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Profile Information
        Profile::create([
            'name' => 'Kylin Cabrera',
            'title' => "Hi, I'm Kylin Cabrera.",
            'description' => 'A Fresh Computer Science Graduate majoring in Game Development. I bridge the gap between complex game logic and seamless web experiences. I’m passionate about building interactive systems and clean, efficient code.',
            'profile_image' => 'images/PicProfile.jpg',
            'hover_image' => 'images/PicProfileHover.jpg',
            'email' => 'kylin.cabrera@gmail.com'
        ]);

        // 2. Technical Skills
        $skills = ['C#', 'Unity', 'JavaScript', 'MySQL', 'PHP', 'Laravel'];
        foreach ($skills as $skillName) {
            Skill::create(['name' => $skillName]);
        }

        // 3. Projects
        Project::create([
            'title' => 'SQL Database',
            'description' => 'A SQL database management system built with PHP.',
            'image' => 'images/Sql.png',
            'tech' => 'MySQL, PHP'
        ]);

        Project::create([
            'title' => 'Mystic Woods',
            'description' => 'An educational 3D game built in Unity using C#.',
            'image' => 'images/Unity.png',
            'tech' => 'C#, Unity'
        ]);

        // 4. Education / Experience
        Education::create([
            'institution' => 'University of St. LaSalle Bacolod',
            'degree' => 'Bachelor of Science in Computer Science',
            'major' => 'Game Development',
            'years' => '2022 - 2026'
        ]);
    }
}
