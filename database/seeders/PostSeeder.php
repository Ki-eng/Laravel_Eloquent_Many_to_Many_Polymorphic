<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path: 'database/json/posts.json');

        $data = collect(json_decode($json));

        $data->each(function($post){
            Post::create([
               'title' => $post->title,
               'description' => $post->description
            ]);
        });
    }
}
