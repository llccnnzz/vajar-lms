<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Presensi Sekolah - Multiple Classes</title>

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

        .class-section {
            margin-bottom: 20px;
        }

        .class-header {
            margin-bottom: 15px;
        }

        .class-header h2 {
            font-size: 20px;
            margin: 5px 0 3px 0;
            font-weight: bold;
        }

        .class-header h4 {
            font-size: 16px;
            margin: 3px 0 8px 0;
            font-weight: normal;
        }

        .class-header hr {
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
    @php
        $monthArray = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
    @endphp

    <!-- Cover Page -->
    <div class="page-header">
        <h2>LAPORAN PRESENSI SEKOLAH</h2>
        <h3>Bulan {{ $monthArray[$month] }}</h3>
        <h4>Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}</h4>
        <h4 style="margin-top: 30px;">Total Kelas: {{ count($classGroupsData) }}</h4>
    </div>

    <div class="page-break"></div>

    <!-- Loop through each class group -->
    @foreach($classGroupsData as $index => $classData)
        <div class="class-section">
            <!-- Class Header -->
            <div class="class-header text-center">
                <h2>Presensi Sekolah Kelas {{ '(' . $classData['classGroup']->degree->degree . ')  ' . $classData['classGroup']->name }}</h2>
                <h4>Bulan {{ $monthArray[$month] }}</h4>
                <hr>
            </div>

            <!-- Attendance Table -->
            <table class="table text-center">
                <tr>
                    <th>No.</th>
                    <th>Nama</th>
                    @for($i = 1; $i <= $classData['daysInMonth']; $i++)
                        <th>{{ $i }}</th>
                    @endfor
                </tr>
                @foreach($classData['students'] as $student)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td style="text-align: left;">{{ $student->name }}</td>
                        @for($i = 1; $i <= $classData['daysInMonth']; $i++)
                            @if($student->attendance->count() > 0)
                                @php $rowStatus = true; @endphp
                                @foreach($student->attendance as $item)
                                    @if($item->type == 'school' && date('d', strtotime($item->date)) == $i)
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

                                            @default
                                                @php $rowStatus = false; @endphp
                                                <td>-</td>
                                        @endswitch
                                    @endif
                                @endforeach
                                @if($rowStatus)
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

        <!-- Page break between classes (except last one) -->
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>
</html>
