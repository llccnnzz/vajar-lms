<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class StudyYear extends Model
{
    use HasFactory, HasHashid, HashidRouting;
    protected $guarded = [];

    public function course()
    {
        return $this->hasMany(Course::class);
    }
}
