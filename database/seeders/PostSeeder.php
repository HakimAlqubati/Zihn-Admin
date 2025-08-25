<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Post;
use App\Models\User;
use App\Models\Category;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        Post::query()->delete();

        $author = User::first() ?? User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        $categories = Category::all();

        $posts = [
            [
                'title' => ['ar' => 'أول مقال', 'en' => 'First Post'],
                'excerpt' => ['ar' => 'ملخص قصير', 'en' => 'Short excerpt'],
                'content' => ['ar' => 'محتوى عربي', 'en' => 'English content'],
                'slug' => 'first-post',
                'status' => 'published',
                'author_id' => $author->id,
            ],
            [
                'title' => ['ar' => 'ثاني مقال', 'en' => 'Second Post'],
                'excerpt' => ['ar' => 'مقتطف', 'en' => 'Excerpt'],
                'content' => ['ar' => 'نص عربي', 'en' => 'EN text'],
                'slug' => 'second-post',
                'status' => 'published',
                'author_id' => $author->id,
            ],
        ];

        foreach ($posts as $p) {
            $post = Post::create($p);
            if ($categories->count()) {
                $post->categories()->attach($categories->random(1)->pluck('id'));
            }
        }
    }
}
