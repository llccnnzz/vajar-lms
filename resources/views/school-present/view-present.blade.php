@php
    if (!($isMultiple ?? false)) {
        $groupedData = [
            [
                'classGroup' => $classGroup ?? null,
                'month' => $month ?? null,
                'students' => $students ?? collect(),
            ]
        ];
    }
@endphp

@if(empty($groupedData) || (count($groupedData) === 1 && (!isset($groupedData[0]['classGroup']) || !$groupedData[0]['classGroup'])))
    <img src="{{ asset('assets/images/illustration/empty.svg') }}" class="mx-auto d-block"
        style="max-width: 400px" alt="">
    <h4 class="text-center">Opps! Tidak ada data untuk ditampilkan</h4>
@else
@foreach($groupedData as $index => $group)

    @if($index > 0)
        <hr class="my-4">
    @endif

    @if($group['classGroup'])
    <h5 class="mb-3">
        <strong>Kelas:</strong> {{ $group['classGroup']->degree->degree }} {{ $group['classGroup']->name }} | 
        <strong>Bulan:</strong> {{ \Carbon\Carbon::create()->month($group['month'])->translatedFormat('F') }} {{ $studyYear->year ?? '' }}
    </h5>
    @endif

    @if($group['students']->count() > 0)
    <div class="table-container table-wrapper mt-3" style="overflow-x: auto; margin-left: 0;">
        <table id="table-presence" class="table table-bordered table-hover table-sm mt-2" style="width: 100%;">
            <thead class="table-light">
                <tr>
                    <th class="text-center">NO</th>
                    <th class="text-center" style="min-width: 160px;">NAMA SISWA</th>
                    @for($i = 1;$i <= date('t', strtotime($studyYear->year .'-'. str_pad($group['month'], 2, 0, STR_PAD_LEFT) .'-01'));$i++)
                        <th>{{ $i }}</th>
                    @endfor
                </tr>
            </thead>
            <tbody>
                @foreach($group['students'] as $student)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td>{{ $student->name }}</td>
                    @for($i = 1;$i <= date('t', strtotime($studyYear->year .'-'. str_pad($group['month'], 2, 0, STR_PAD_LEFT) .'-01'));$i++)

                    @if(checkHoliday($studyYear->year .'-'. str_pad($group['month'], 2, 0, STR_PAD_LEFT) .'-'. str_pad($i, 2, 0, STR_PAD_LEFT)))
                        <td class="text-center">L</td>
                        @continue
                    @endif

                        @if($student->attendance->count() > 0)
                            @php $rowStatus = true; @endphp
                            @foreach($student->attendance as $item)
                                @if($item->type == 'school' && date('d', strtotime($item->date)) == $i)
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
                                        @default
                                            @php $rowStatus = false; @endphp
                                            <td class="text-center">-</td>
                                    @endswitch
                                @endif
                            @endforeach
                            @if($rowStatus)
                                <td class="text-center">-</td>
                            @endif
                        @else
                            <td class="text-center">-</td>
                        @endif
                    @endfor
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="alert alert-info mt-2 mb-5">Tidak ada data siswa untuk kelas dan bulan ini.</div>
    @endif

@endforeach
@endif