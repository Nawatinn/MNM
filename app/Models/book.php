<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model{

    protected $table = "sach";
    protected $primaryKey = "id";
    public $timestamps = false;
}