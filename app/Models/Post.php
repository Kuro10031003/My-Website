<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    public const STATUSES = ['todo' => 'Todo', 'doing' => 'Doing', 'done' => 'Done'];

    protected $fillable = ["title","body","status"];
}
