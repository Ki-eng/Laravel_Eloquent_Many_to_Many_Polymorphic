<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
        // if specific columns of a table we want to see
        $tags = Tag::with(['posts:title,description','videos'])->find(3);
        echo "<h1> All Posts </h1>";
        foreach($tags->posts as $post){
            echo "<h2> $post->title </h2>";
            echo "<p> $post->description </p>" ;
            echo "<hr>";
        }
        echo "<h1> All Videos </h1>";
        foreach($tags->videos as $video){
            echo "<h2> $video->title </h2>";
            echo "<p> $video->url </p>" ;
            echo "<hr>";
        }


        // $tags = Tag::with(['posts:title,description','videos'])->find(3);
        // return $tags;


        // $tags = Tag::with(['posts','videos'])->find(1);
        // return $tags;

        // or

        // $tags = Tag::with('posts')->with('videos')->find(1);
        // return $tags;
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
