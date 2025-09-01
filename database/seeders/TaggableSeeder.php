<?php

namespace Database\Seeders;

use App\Models\Taggable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class TaggableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $json = File::get(path: 'database/json/taggables.json');

        $data = collect(json_decode($json));

        $data->each(function($tag){
            Taggable::create([
               'tag_id' => $tag->tag_id,
               'taggable_id' => $tag->taggable_id,
               'taggable_type' => $tag->taggable_type
            ]);
        });
    }
}
