<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::with('tags')->get();

        foreach($posts as $post){
            echo "<h1> $post->title </h1>";
            echo "<p> $post->description </p>";
            foreach($post->tags as $tag){
                echo "$tag->tag_name / ";
            }
        }

        // $post = Post::with('tags')->get();
        // return $post;

        // $post = Post::with('tags')->find(3);
        // return $post->tags;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $post = Post::find(3);
        $post->tags()->attach(2);
        
        // $post = Post::find(3);
        // $post->tags()->attach([2,3]);

        // $post = Post::create([
        //     'title' => 'news title seven',
        //     'description' => 'news title seven description'
        // ]);
        // $post->tags()->attach(5);


        // $post = Post::create([
        //     'title' => 'news title seven',
        //     'description' => 'news title seven description'
        // ]);


        // $post->tags()->create([
        //     'tag_name' => 'urhaan'
        // ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
