<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Ebook extends Model
{
    use HasFactory, SoftDeletes, HasHashid, HashidRouting;

    protected $fillable = [
        'ebook_category_id',
        'isbn',
        'title',
        'author',
        'publisher',
        'publication_year',
        'cover_image',
        'description',
        'file_path',
        'file_format',
        'file_size',
        'total_pages'
    ];

    protected $appends = ['hashid'];

    protected $casts = [
        'publication_year' => 'integer',
        'file_size' => 'decimal:2',
        'total_pages' => 'integer'
    ];

    public function ebookCategory()
    {
        return $this->belongsTo(EbookCategory::class);
    }

    public function ebookAccesses()
    {
        return $this->hasMany(EbookAccess::class);
    }

    public function getFileSizeFormatted()
    {
        return number_format($this->file_size, 2) . ' MB';
    }

    public function getFileFormatUpper()
    {
        return strtoupper($this->file_format);
    }
}
