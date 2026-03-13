<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\Project;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        if (!User::where('email', 'admin@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => bcrypt('password'),
            ]);
        }

        Project::create([
            'title' => 'E-commerce Website',
            'description' => 'A fully functional e-commerce platform built with Laravel and Tailwind CSS.',
            'link' => 'https://example.com',
        ]);

        Project::create([
            'title' => 'Portfolio Design',
            'description' => 'Modern and clean portfolio design for a digital artist.',
            'link' => 'https://example.com',
        ]);

        Post::create([
            'title' => 'The Future of Web Development',
            'slug' => 'the-future-of-web-development',
            'content' => '<p>Web development is constantly evolving with new technologies and frameworks.</p>',
            'meta_title' => 'Future of Web Dev',
            'meta_description' => 'Exploring the next generation of web technologies.',
        ]);

        Post::create([
            'title' => 'Why SEO Matters in 2024',
            'slug' => 'why-seo-matters-in-2024',
            'content' => '<p>SEO remains a critical part of any digital strategy to drive organic traffic.</p>',
            'meta_title' => 'SEO in 2024',
            'meta_description' => 'Learn why SEO is still king for online visibility.',
        ]);
    }
}
