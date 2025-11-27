@php
    if (!($isMultiple ?? false)) {
        $groupedData = [
            [
                'course' => $course,
                'students' => $students,
            ]
        ];
    }
@endphp

@foreach($groupedData as $index => $group)

    @if($index > 0)
        <div style="margin-top: 30px;"></div>
    @endif

    <h5 class="mb-2">
        <strong>Kelas:</strong>
        {{ $group['course']->classGroup->degree->degree ?? '' }}
        {{ $group['course']->classGroup->name ?? '' }} |
        <strong>Pelajaran:</strong>
        {{ $group['course']->subject->name ?? '' }}
    </h5>

    @if($group['students']->count() > 0)

        <div class="table-container table-wrapper" style="overflow-x: auto; margin-left: 0">

            <table class="table table-bordered table-hover table-sm mt-2" style="width: 100%;">
                <thead class="table-light">
                    <tr>
                        <th class="text-center">No</th>

                        {{-- Nama tidak wrap --}}
                        <th class="text-center" style="white-space: nowrap; min-width: 160px;">
                            Nama
                        </th>

                        @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)
                            <th style="white-space: nowrap;">Pertemuan ke-{{ $i }}</th>
                        @endfor
                    </tr>
                </thead>

                <tbody>
                    @foreach ($group['students'] as $student)
                        <tr>
                            <td class="text-center">{{ $loop->iteration }}</td>

                            {{-- Nama selalu 1 baris --}}
                            <td class="first-col" style="white-space: nowrap; width: max-content;">
                                <a href="javascript:void(0)">
                                    <span class="search-siswa"
                                          data-nisn="{{ $student->nisn }}"
                                          style="cursor:pointer;">
                                        {{ $student->name }}
                                    </span>
                                </a>
                            </td>

                            {{-- Attendance --}}
                            @for ($i = 1; $i <= $group['course']->number_of_meetings; $i++)

                                @php $rowStatus = true; @endphp

                                @foreach ($student->attendance as $item)
                                    @if ($item->type == 'course' && $item->number_of_meetings == $i)
                                        @php $rowStatus = false; @endphp
                                        <td class="text-center">
                                            @switch($item->status)
                                                @case('present') H @break
                                                @case('permission') I @break
                                                @case('sick') S @break
                                                @case('absent') A @break
                                                @case('late') T @break
                                                @case('forget') LA @break
                                                @case('holiday') L @break
                                                @default -
                                            @endswitch
                                        </td>
                                    @endif
                                @endforeach

                                @if ($rowStatus)
                                    <td class="text-center">-</td>
                                @endif

                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    @else
        <div class="alert alert-info mt-2 mb-5">Tidak ada data siswa untuk kelas dan mata pelajaran ini.</div>
    @endif

@endforeach