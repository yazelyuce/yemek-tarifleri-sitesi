<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;



class Recipe extends Model
{
    protected $fillable = [
        'user_id', 'category_id', 'title', 'slug',
        'description', 'prep_time', 'cook_time', 'servings', 'image_path'
    ];

    // Kategoriyi çekmek için
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Hazırlanış adımlarını çekmek için
    public function steps()
    {
        return $this->hasMany(RecipeStep::class)->orderBy('step_number', 'asc');
    }

    public function ingredients()
    {
        // Bir tarifin birden fazla malzemesi olabilir
        // 'withPivot' ile miktar ve birim bilgilerini de çekiyoruz
        return $this->belongsToMany(Ingredient::class)
            ->withPivot('quantity', 'unit')
            ->withTimestamps();
    }
}
