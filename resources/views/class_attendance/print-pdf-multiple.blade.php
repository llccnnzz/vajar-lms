<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Presensi Kelas Ajar - Multiple Subjects</title>

    <style>
        * {
            font-family: 'Times New Roman', Times, serif;
            margin: 0;
            padding: 0;
        }

        body {
            padding: 20px;
        }

        .text-center {
            text-align: center;
        }

        .page-header {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 80%;
            text-align: center;
        }

        .page-header h2 {
            font-size: 30px;
            font-weight: bold;
            color: #000;
            margin: 0 0 30px 0;
            text-transform: uppercase;
            line-height: 1.5;
        }

        .page-header h3 {
            font-size: 28px;
            color: #000;
            margin: 20px 0;
            font-weight: bold;
        }

        .page-header h4 {
            font-size: 20px;
            color: #000;
            margin: 15px 0;
            font-weight: normal;
            line-height: 1.6;
        }

        .subject-section {
            margin-bottom: 20px;
        }

        .subject-header {
            margin-bottom: 15px;
        }

        .subject-header h2 {
            font-size: 20px;
            margin: 5px 0 3px 0;
            font-weight: bold;
        }

        .subject-header h3 {
            font-size: 19px;
            margin: 3px 0 8px 0;
            font-weight: bold;
        }

        .subject-header hr {
            border: none;
            border-top: 2px solid #000;
            margin: 5px 0 10px 0;
        }

        .table {
            border-collapse: collapse;
            width: 100%;
        }

        .table th, .table td {
            border: 1px solid #373737;
            font-size: 9px;
            padding: 3px;
        }

        .table th {
            font-weight: bold;
            font-size: 9px;
        }

        .page-break {
            page-break-after: always;
        }

        tr {
            page-break-inside: avoid;
        }
    </style>
</head>
<body>
    <!-- Cover Page -->
    <div class="page-header">
        <h2>LAPORAN PRESENSI KELAS AJAR</h2>
        <h3>{{ $classGroup->degree->degree . ' ' . $classGroup->name }}</h3>
        <h4>Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}<br>
            Semester {{ $semester == '1' ? 'Ganjil' : 'Genap' }}</h4>
        <h4 style="margin-top: 30px;">Total Mata Pelajaran: {{ count($coursesData) }}</h4>
    </div>

    <div class="page-break"></div>

    <!-- Loop through each course -->
    @foreach($coursesData as $index => $courseData)
        <div class="subject-section">
            <!-- Subject Header -->
            <div class="subject-header text-center">
                <h2>Presensi Kelas {{ '(' . $courseData['course']->classGroup->degree->degree . ')  ' . $courseData['course']->classGroup->name }}</h2>
                <h3>Pelajaran {{ $courseData['course']->subject->name }}</h3>
                <hr>
            </div>

            <!-- Attendance Table -->
            <table class="table text-center">
                <tr>
                    <th rowspan="2">No.</th>
                    <th rowspan="2">Nama</th>
                    @for ($i = 1; $i <= $courseData['course']->number_of_meetings; $i++)
                        <th>Pertemuan ke-{{ $i }}</th>
                    @endfor
                </tr>
                <tr>
                    @for ($i = 1; $i <= $courseData['course']->number_of_meetings; $i++)
                        @php
                            $meetingDate = null;
                            foreach($courseData['students'] as $student) {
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
                        <th style="font-size: 8px; font-weight: normal;">
                            @if($meetingDate)
                                {{ \Carbon\Carbon::parse($meetingDate)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </th>
                    @endfor
                </tr>
                @foreach($courseData['students'] as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="text-align: left;">{{ $student->name }}</td>
                        @for ($i = 1; $i <= $courseData['course']->number_of_meetings; $i++)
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
        </div>

        <!-- Page break between subjects (except last one) -->
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>
</html>
