<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Mtvs\EloquentHashids\HasHashid;
use Mtvs\EloquentHashids\HashidRouting;

class HolidaySetting extends Model
{
     use HasFactory, HasHashid, HashidRouting;

     protected $guarded = [];

     public function isHoliday($date)
     {
          $dayName = Carbon::parse($date)->format('l');

          if (in_array($dayName, [$this->day_1, $this->day_2])) return true;
          if (in_array($date, [$this->date_1, $this->date_2, $this->date_3])) return true;
          if ($this->start_range_1 && $this->end_range_1 && $date >= $this->start_range_1 && $date <= $this->end_range_1) return true;
          if ($this->start_range_2 && $this->end_range_2 && $date >= $this->start_range_2 && $date <= $this->end_range_2) return true;
          
          return false;
     }
}
