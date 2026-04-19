<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    // Bu satırı ekleyerek 'name' ve 'slug' alanlarının doldurulabilir olduğunu onaylıyoruz
    protected $fillable = ['name', 'slug'];
}
