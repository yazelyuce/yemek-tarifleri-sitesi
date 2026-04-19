<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RecipeStep extends Model
{
    // Veritabanına toplu kayıt yapılabilmesi için bu alanlara izin veriyoruz
    protected $fillable = [
        'recipe_id',
        'step_number',
        'instruction'
    ];

    // Opsiyonel: Her adımın bir tarife ait olduğunu belirtmek için (İlişki)
    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}
