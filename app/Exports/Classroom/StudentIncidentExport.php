<?php

namespace App\Exports\Classroom;

use Maatwebsite\Excel\Concerns\FromCollection;

class StudentIncidentExport implements FromCollection
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        //
    }
}
