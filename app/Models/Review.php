<?php
// app/Models/Review.php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = ['recipe_id', 'reviewer_name', 'rating', 'comment'];

    public function recipe()
    {
        return $this->belongsTo(Recipe::class);
    }
}