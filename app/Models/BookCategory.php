<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class BookCategory extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $fillable = [
        'name',
        'description'
    ];

    protected $appends = ['hashid'];

    public function books()
    {
        return $this->hasMany(Book::class);
    }
}
