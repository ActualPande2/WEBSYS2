<?php

namespace App\Models;

use Database\Factories\CategoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

#[Fillable(['name', 'description'])]
class Category extends Model
{
    /** @use HasFactory<CategoryFactory> */
    use HasFactory;

    public $timestamps = false;

    public function threads(): HasMany
    {
        return $this->hasMany(Thread::class);
    }

    /**
     * Get replies posted on threads in this category.
     */
    public function replies(): HasManyThrough
    {
        return $this->hasManyThrough(Reply::class, Thread::class);
    }
}
