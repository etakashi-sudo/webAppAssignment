<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    // title, price, descriptionのみ保存を許可
    protected $fillable = ['title', 'price', 'description'];
}
