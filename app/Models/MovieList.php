<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Laravel\Sanctum\HasApiTokens;

class MovieList extends Model
{
    /** @use HasFactory<\Database\Factories\MovieListFactory> */
    use HasFactory, HasApiTokens;

    protected $fillable = [
        'name',
        'description',
        'user_id',
    ];
    public function movies()
    {
        return $this->belongsToMany(Movie::class, 'list_movie');
    }
    public function user()
    {
        return $this->bleongsTo(User::class);
    }
}
