<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class Certificate extends Model
{
    use HasFactory, HasHashid, HashidRouting;

    protected $guarded = [];
    protected $appends = ['hashid'];
    protected $dates = ['completion_date'];

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function teachingMaterial()
    {
        return $this->belongsTo(TeachingMaterial::class);
    }

    /**
     * Generate certificate number: 001/DSV/2025
     */
    public static function generateCertificateNumber()
    {
        $year = date('Y');
        $lastCert = self::whereYear('created_at', $year)
            ->orderBy('id', 'desc')
            ->first();

        $number = $lastCert ? (intval(explode('/', $lastCert->certificate_number)[0]) + 1) : 1;

        return sprintf('%03d/DSV/%s', $number, $year);
    }
}

