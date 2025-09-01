<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    // taggable = table name without s
    public function tags(){
        return $this->morphToMany(Tag::class,'taggable');
    }
    protected $guarded = [];
    public $timestamps = false;
}
