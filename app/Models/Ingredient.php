<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ingredient extends Model
{
    // 'name' alanının dışarıdan doldurulmasına izin veriyoruz
    protected $fillable = ['name'];

    // Opsiyonel: Malzemelerin tariflerle ilişkisini tanımlayalım (Many-to-Many)
    public function recipes()
    {
        return $this->belongsToMany(Recipe::class)
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
}
