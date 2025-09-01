<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path: 'database/json/tags.json');

        $data = collect(json_decode($json));

        $data->each(function($tag){
            Tag::create([
               'tag_name' => $tag->tagName
            ]);
        });
    }
}
