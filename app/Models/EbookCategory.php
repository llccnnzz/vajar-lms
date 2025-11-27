<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class EbookCategory extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $fillable = [
        'name',
        'description'
    ];

    protected $appends = ['hashid'];

    public function ebooks()
    {
        return $this->hasMany(Ebook::class);
    }
}
