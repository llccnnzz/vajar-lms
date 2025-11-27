@if($isMultiple ?? false)
    @foreach($groupedData as $index => $group)
        @if($index > 0)
            <tr><td colspan="100">&nbsp;</td></tr>
            <tr><td colspan="100">&nbsp;</td></tr>
        @endif
        <table cellpadding="4" width="100%">
            <tr>
                <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $group['course']->number_of_meetings }}">
                    Presensi Kelas Ajar {{ '(' . $group['course']->classGroup->degree->degree . ')  ' . $group['course']->classGroup->name }}
                </th>
            </tr>
            <tr>
                <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $group['course']->number_of_meetings }}">
                    Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}
                </th>
            </tr>
            <tr>
                <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $group['course']->number_of_meetings }}">
                    Semester {{ $studyYear->semester == 1 ? 'Ganjil' : 'Genap' }}
                </th>
            </tr>
            <tr>
                <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $group['course']->number_of_meetings }}">
                    Pelajaran {{ $group['course']->subject->name }}
                </th>
            </tr>
            <tr>
                <th style="text-align: center" colspan="{{ 2 + $group['course']->number_of_meetings }}"></th>
            </tr>
            <tr>
                <th style="text-align: center;font-weight: bold" rowspan="2">No</th>
                <th style="text-align: center;font-weight: bold" rowspan="2">Nama</th>
                @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)
                    <th style="text-align: center;font-weight: bold">Pertemuan {{ $i }}</th>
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
                    <th style="text-align: center;font-weight: normal;font-size: 10px;">
                        @if($meetingDate)
                            {{ \Carbon\Carbon::parse($meetingDate)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </th>
                @endfor
            </tr>
            @foreach($group['students'] as $student)
                <tr style="margin-top: 5px">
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
    @endforeach
@else
<table cellpadding="4" width="100%">
    <tr>
        <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $course->number_of_meetings }}">
            Presensi Kelas Ajar {{ '(' . $course->classGroup->degree->degree . ')  ' . $course->classGroup->name }}
        </th>
    </tr>
    <tr>
        <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $course->number_of_meetings }}">
            Tahun Ajaran {{ $studyYear->year . '/' . ($studyYear->year + 1) }}
        </th>
    </tr>
    <tr>
        <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $course->number_of_meetings }}">
            Semester {{ $studyYear->semester == 1 ? 'Ganjil' : 'Genap' }}
        </th>
    </tr>
    <tr>
        <th style="text-align: center;font-weight: bold" colspan="{{ 2 + $course->number_of_meetings }}">
            Pelajaran {{ $course->subject->name }}
        </th>
    </tr>
    <tr>
        <th style="text-align: center" colspan="{{ 2 + $course->number_of_meetings }}"></th>
    </tr>
    <tr>
        <th style="text-align: center;font-weight: bold" rowspan="2">No</th>
        <th style="text-align: center;font-weight: bold" rowspan="2">Nama</th>
        @for ($i = 1; $i <= $course->number_of_meetings; $i++)
            <th style="text-align: center;font-weight: bold">Pertemuan {{ $i }}</th>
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
            <th style="text-align: center;font-weight: normal;font-size: 10px;">
                @if($meetingDate)
                    {{ \Carbon\Carbon::parse($meetingDate)->format('d/m/Y') }}
                @else
                    -
                @endif
            </th>
        @endfor
    </tr>
    @foreach($students as $student)
        <tr style="margin-top: 5px">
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
