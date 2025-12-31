<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Testing\Fluent\Concerns\Has;

class Category extends Model
{
    use HasFactory;


    protected $table = 'tblcategories';
    protected $primaryKey = 'category_id';
    protected $fillable = [
        'category_name',
        'description',
        'image',
    ];
    public $timestamps = false;
}
