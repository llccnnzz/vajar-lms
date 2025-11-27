<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{$title}}</title>

    <style>
        .text-center {
            text-align: center;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th, .table td {
            border: 1px solid #373737;
            font-size: 10px;
        }
    </style>
</head>
<body>
@if($isMultiple ?? false)
    @foreach($groupedData as $index => $group)
        @if($index > 0)
            <div style="page-break-before: always;"></div>
        @endif
        <h2 class="text-center">
            Presensi Kelas Ajar {{ '(' . $group['course']->classGroup->degree->degree . ')  ' . $group['course']->classGroup->name }}<br>
            Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}<br>
            Semester {{ $studyYear->semester == 1 ? 'Ganjil' : 'Genap' }}
        </h2>
        <hr style="margin: 2px 0px">
        <h2 class="text-center">Pelajaran {{ $group['course']->subject->name }}</h2>
        <table class="table text-center" cellpadding="4" width="100%">
            <tr>
                <th rowspan="2">No.</th>
                <th rowspan="2">Nama </th>
                @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)
                    <th>Pertemuan ke-{{ $i }}</th>
                @endfor
            </tr>
            <tr>
                @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)
                    @php
                        $meetingDate = null;
                        foreach($group['students'] as $student) {
                            if($student->attendance->count() > 0) {
                                foreach($student->attendance as $attendance) {
                                    if($attendance->type == 'course' && $attendance->number_of_meetings == $i) {
                                        $meetingDate = $attendance->date;
                                        break 2;
                                    }
                                }
                            }
                        }
                    @endphp
                    <th style="font-weight: normal;font-size: 8px;">
                        @if($meetingDate)
                            {{ \Carbon\Carbon::parse($meetingDate)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </th>
                @endfor
            </tr>
            @foreach($group['students'] as $student)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)
                        @if ($student->attendance->count() > 0)
                            @php $rowStatus = true; @endphp
                            @foreach ($student->attendance as $item)
                                @if ($item->type == 'course' && $item->number_of_meetings == $i)
                                    @switch($item->status)
                                        @case('present')
                                            @php $rowStatus = false; @endphp
                                            <td>H</td>
                                        @break

                                        @case('permission')
                                            @php $rowStatus = false; @endphp
                                            <td>I</td>
                                        @break

                                        @case('sick')
                                            @php $rowStatus = false; @endphp
                                            <td>S</td>
                                        @break

                                        @case('absent')
                                            @php $rowStatus = false; @endphp
                                            <td>A</td>
                                        @break

                                        @case('late')
                                            @php $rowStatus = false; @endphp
                                            <td>T</td>
                                        @break

                                        @case('forget')
                                            @php $rowStatus = false; @endphp
                                            <td>LA</td>
                                        @break

                                        @case('holiday')
                                            @php $rowStatus = false; @endphp
                                            <td>L</td>
                                        @break

                                        @default
                                            @php $rowStatus = false; @endphp
                                            <td>-</td>
                                    @endswitch
                                @endif
                            @endforeach
                            @if ($rowStatus)
                                <td>-</td>
                            @endif
                        @else
                            <td>-</td>
                        @endif
                    @endfor
                </tr>
            @endforeach
        </table>
    @endforeach
@else
    <h2 class="text-center">
        Presensi Kelas {{ '(' . $course->classGroup->degree->degree . ')  ' . $course->classGroup->name }}<br>
        Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}<br>
        Semester {{ $studyYear->semester == 1 ? 'Ganjil' : 'Genap' }}
    </h2>
    <hr style="margin: 2px 0px">
    <h2 class="text-center">Pelajaran {{ $course->subject->name }}</h2>
    <table class="table text-center" cellpadding="4" width="100%">
        <tr>
            <th rowspan="2">No.</th>
            <th rowspan="2">Nama </th>
            @for ($i = 1; $i <= $course->number_of_meetings; $i++)
                <th>Pertemuan ke-{{ $i }}</th>
            @endfor
        </tr>
        <tr>
            @for ($i = 1; $i <= $course->number_of_meetings; $i++)
                @php
                    $meetingDate = null;
                    foreach($students as $student) {
                        if($student->attendance->count() > 0) {
                            foreach($student->attendance as $attendance) {
                                if($attendance->type == 'course' && $attendance->number_of_meetings == $i) {
                                    $meetingDate = $attendance->date;
                                    break 2;
                                }
                            }
                        }
                    }
                @endphp
                <th style="font-size: 9px; font-weight: normal;">
                    @if($meetingDate)
                        {{ \Carbon\Carbon::parse($meetingDate)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </th>
            @endfor
        </tr>
        @foreach($students as $student)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $student->name }}</td>
                @for ($i = 1; $i <= $course->number_of_meetings; $i++)
                @if ($student->attendance->count() > 0)
                    @php $rowStatus = true; @endphp
                    @foreach ($student->attendance as $item)
                        @if ($item->type == 'course' && $item->number_of_meetings == $i)
                            @switch($item->status)
                                @case('present')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">H</td>
                                @break

                                @case('permission')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">I</td>
                                @break

                                @case('sick')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">S</td>
                                @break

                                @case('absent')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">A</td>
                                @break

                                @case('late')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">T</td>
                                @break
                                @case('forget')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">LA</td>
                                @break
                                @case('holiday')
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">L</td>
                                @break

                                @default
                                    @php $rowStatus = false; @endphp
                                    <td class="text-center">-</td>
                            @endswitch
                        @endif
                    @endforeach
                    @if ($rowStatus)
                        <td class="text-center">-</td>
                    @endif
                    @else
                        <td class="text-center">-</td>
                    @endif
                @endfor
            </tr>
        @endforeach
    </table>
@endif
</body>
</html>
