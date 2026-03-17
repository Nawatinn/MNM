<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model{

    protected $table = "dm_the_loai";
    protected $primaryKey = "id";
    public $timestamps = false;
}