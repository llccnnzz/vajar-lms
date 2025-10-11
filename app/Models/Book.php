<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Book extends Model
{
    use HasFactory, SoftDeletes, HasHashid, HashidRouting;

    protected $fillable = [
        'book_category_id',
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'cover_image',
        'description',
        'stock_quantity',
        'available_quantity'
    ];

    protected $appends = ['hashid'];

    protected $casts = [
        'publication_year' => 'integer',
        'stock_quantity' => 'integer',
        'available_quantity' => 'integer'
    ];

    public function bookCategory()
    {
        return $this->belongsTo(BookCategory::class);
    }

    public function bookLoans()
    {
        return $this->hasMany(BookLoan::class);
    }

    public function isAvailable()
    {
        return $this->available_quantity > 0;
    }

    public function getAvailableStock()
    {
        return $this->available_quantity;
    }
}
