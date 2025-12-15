@extends('layouts.e-presence')

@section('body')
    <style>
        .selection-container {
            min-height: 100vh;
            background: #f5f5f5;
        }

        .header-section {
            background: linear-gradient(135deg, #556ee6 0%, #7366ff 100%);
            text-align: center;
            padding: 40px 20px;
        }

        .header-section img {
            width: 80px;
            height: 80px;
            object-fit: contain;
            filter: drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));
        }

        .header-section h1 {
            color: #fff;
            font-size: 1.6rem;
            font-weight: 700;
            margin-top: 15px;
        }

        .datetime-display {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            padding: 10px 25px;
            display: inline-block;
            margin-top: 15px;
        }

        .datetime-display h5 {
            color: #fff;
            margin: 0;
            font-weight: 500;
            font-size: 1rem;
        }

        .content-section {
            padding: 40px 20px;
        }

        .cards-container {
            display: flex;
            justify-content: center;
            align-items: stretch;
            gap: 30px;
            flex-wrap: wrap;
            max-width: 900px;
            margin: 0 auto;
        }

        .presence-card {
            flex: 1;
            min-width: 280px;
            max-width: 380px;
            background: #fff;
            border-radius: 20px;
            padding: 35px 25px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            text-decoration: none;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .presence-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.15);
        }

        .presence-card.masuk:hover {
            border-color: #34c38f;
        }

        .presence-card.pulang:hover {
            border-color: #f46a6a;
        }

        .presence-card .icon-wrapper {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .presence-card.masuk .icon-wrapper {
            background: linear-gradient(135deg, #34c38f 0%, #20b574 100%);
            box-shadow: 0 8px 25px rgba(52, 195, 143, 0.35);
        }

        .presence-card.pulang .icon-wrapper {
            background: linear-gradient(135deg, #f46a6a 0%, #e74c3c 100%);
            box-shadow: 0 8px 25px rgba(244, 106, 106, 0.35);
        }

        .presence-card .icon-wrapper i {
            font-size: 40px;
            color: #fff;
        }

        .presence-card h2 {
            color: #495057;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 15px;
        }

        .presence-card .shift-info {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 15px;
            margin-top: 15px;
        }

        .presence-card .shift-info .shift-label {
            color: #74788d;
            font-size: 0.8rem;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .presence-card .shift-info .shift-time {
            color: #495057;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .presence-card .shift-info .shift-name {
            color: #74788d;
            font-size: 0.9rem;
            margin-top: 5px;
        }

        .footer-text {
            text-align: center;
            color: #74788d;
            margin-top: 40px;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .cards-container {
                flex-direction: column;
                align-items: center;
            }

            .presence-card {
                width: 100%;
                max-width: 350px;
            }
        }
    </style>

    <div class="selection-container">
        <div class="header-section">
            <img src="{{ asset('assets/images/' . getSetting('logo')) }}" alt="Logo">
            <h1>{{ getSetting('web_name') }}</h1>
            <div class="datetime-display">
                <h5>
                    <span class="date">{{ date('d-m-Y') }}</span> | <span class="time"></span>
                </h5>
            </div>
        </div>

        <div class="content-section">
            <div class="cards-container">
                <!-- Card Masuk -->
                <a href="{{ url('/e-presence/rfid/clock-in') }}" class="presence-card masuk">
                    <div class="icon-wrapper">
                        <i class="mdi mdi-login"></i>
                    </div>
                    <h2>Presensi Masuk</h2>
                    <div class="shift-info">
                        <div class="shift-label">Waktu Masuk</div>
                        @if($entryShifts->count() > 0)
                            @foreach($entryShifts as $shift)
                                <div class="shift-time">
                                    {{ \Carbon\Carbon::parse($shift->start_time_entry)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($shift->last_time_entry)->format('H:i') }}
                                </div>
                                <div class="shift-name">{{ $shift->name }}</div>
                                @if(!$loop->last)
                                    <hr style="border-color: #eee; margin: 10px 0;">
                                @endif
                            @endforeach
                        @else
                            <div class="shift-time" style="font-size: 0.9rem; color: #999;">Tidak ada shift aktif saat ini</div>
                        @endif
                    </div>
                </a>

                <!-- Card Pulang -->
                <a href="{{ url('/e-presence/rfid/clock-out') }}" class="presence-card pulang">
                    <div class="icon-wrapper">
                        <i class="mdi mdi-logout"></i>
                    </div>
                    <h2>Presensi Pulang</h2>
                    <div class="shift-info">
                        <div class="shift-label">Waktu Pulang</div>
                        @if($exitShifts->count() > 0)
                            @foreach($exitShifts as $shift)
                                <div class="shift-time">
                                    {{ \Carbon\Carbon::parse($shift->start_time_exit)->format('H:i') }} -
                                    {{ \Carbon\Carbon::parse($shift->last_time_exit)->format('H:i') }}
                                </div>
                                <div class="shift-name">{{ $shift->name }}</div>
                                @if(!$loop->last)
                                    <hr style="border-color: #eee; margin: 10px 0;">
                                @endif
                            @endforeach
                        @else
                            <div class="shift-time" style="font-size: 0.9rem; color: #999;">Tidak ada shift aktif saat ini</div>
                        @endif
                    </div>
                </a>
            </div>

            <p class="footer-text">Silahkan pilih jenis presensi yang akan dilakukan</p>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(function () {
            updateDateTime();
            setInterval(updateDateTime, 1000);
        });

        function updateDateTime() {
            $(".date").html(moment().format("DD-MM-YYYY"));
            $(".time").html(moment().format("HH:mm:ss"));
        }
    </script>
@endpush