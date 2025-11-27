<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Nilai Semester - Multiple Subjects</title>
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
            font-size: 22px;
            font-weight: bold;
            color: #000;
            margin: 0 0 30px 0;
            text-transform: uppercase;
            line-height: 1.5;
        }

        .page-header h3 {
            font-size: 20px;
            color: #000;
            margin: 20px 0;
            font-weight: bold;
        }

        .page-header h4 {
            font-size: 16px;
            color: #000;
            margin: 15px 0;
            font-weight: normal;
            line-height: 1.6;
        }

        .subject-section {
            margin-bottom: 30px;
        }

        .subject-title {
            padding: 10px;
            margin-bottom: 15px;
        }

        .subject-title h3 {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 5px 0;
        }

        .subject-title p {
            font-size: 13px;
            margin: 3px 0;
        }

        .subject-title hr {
            border: none;
            border-top: 2px solid #000;
            margin: 8px 0 0 0;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #353535;
            padding: 8px;
            font-size: 13px;
        }

        .table th {
            background-color: #e0e0e0;
            font-weight: bold;
            font-size: 13px;
        }

        .table td {
            text-align: left;
        }

        .table td.center {
            text-align: center;
        }

        .page-break {
            page-break-after: always;
        }

        tr {
            page-break-inside: avoid;
        }

        .info-text {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>

<body>
    <!-- Cover Page / Header Info -->
    <div class="page-header">
        <h2>LAPORAN NILAI SEMESTER</h2>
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
            <div class="subject-title">
                <h3>Mata Pelajaran: {{ $courseData['course']->subject->name }}</h3>
                <p class="info-text">
                    Kelas: {{ $courseData['course']->classGroup->degree->degree . ' ' . $courseData['course']->classGroup->name }} | 
                    Jumlah Siswa: {{ count($courseData['students']) }}
                </p>
                <hr>
            </div>

            <!-- Student Scores Table -->
            <table class="table">
                <thead>
                    <tr>
                        <th width="5%" class="center">No.</th>
                        <th width="15%">NIS/NISN</th>
                        <th width="40%">Nama Siswa</th>
                        <th width="10%" class="center">L/P</th>
                        <th width="10%" class="center">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($courseData['students'] as $student)
                        <tr>
                            <td class="center">{{ $loop->iteration }}</td>
                            <td>{{ $student->student->identity_number }}</td>
                            <td>{{ $student->student->name }}</td>
                            <td class="center">{{ $student->student->gender == 'male' ? 'L' : 'P' }}</td>
                            <td class="center">{{ number_format($student->score, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Summary Stats (optional) -->
            <div class="info-text">
                <strong>Statistik:</strong> 
                Rata-rata: {{ number_format($courseData['students']->avg('score'), 2) }} | 
                Tertinggi: {{ number_format($courseData['students']->max('score'), 2) }} | 
                Terendah: {{ number_format($courseData['students']->min('score'), 2) }}
            </div>
        </div>

        <!-- Page break between subjects (except last one) -->
        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach

</body>

</html>
