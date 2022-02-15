<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Assignment extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
