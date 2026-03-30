<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
   use HasFactory;

    protected $fillable = ['name', 'category_id', 'price', 'qty', 'status', 'image'];

    /**
     * Define the relationship to the Category model.
     * A Product belongs to one Category.
     * This method must be named 'category' to match the 'with()' call.
     */
    public function category()
    {
        // Assuming your foreign key is 'category_id'
        return $this->belongsTo(Category::class);
    }
}
