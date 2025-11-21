<?php
// app/Models/Recipe.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'ingredients', 'instructions',
        'prep_time', 'cook_time', 'servings', 'difficulty',
        'image_url', 'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function getTotalTimeAttribute()
    {
        return $this->prep_time + $this->cook_time;
    }
}