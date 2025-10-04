<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class VideoCourseDetail extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];

    public function teachingMaterial()
    {
        return $this->belongsTo(TeachingMaterial::class);
    }

    public function discussions()
    {
        return $this->hasMany(VideoCourseDiscussion::class);
    }
}
