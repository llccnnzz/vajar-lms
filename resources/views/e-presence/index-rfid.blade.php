@extends('layouts.e-presence')

@section('body')
    <style>
        body {
            margin: 0;
            padding: 0;
            overflow-x: hidden;
        }

        .rfid-container {
            min-height: 100vh;
            background: #f5f5f5;
            display: flex;
            flex-direction: column;
        }

        .header-section {
            background: linear-gradient(135deg, #556ee6 0%, #7366ff 100%);
            text-align: center;
            padding: 25px 20px;
            position: relative;
        }

        .back-link {
            position: absolute;
            top: 20px;
            left: 20px;
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 5px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 8px;
            transition: all 0.3s ease;
            font-size: 0.9rem;
        }

        .back-link:hover {
            background: rgba(255, 255, 255, 0.25);
            color: #fff;
        }

        .header-section img {
            width: 60px;
            height: 60px;
            object-fit: contain;
        }

        .header-section h1 {
            color: #fff;
            font-size: 1.4rem;
            font-weight: 700;
            margin: 10px 0 5px;
        }

        .mode-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 20px;
            border-radius: 25px;
            font-weight: 600;
            font-size: 0.9rem;
            margin-top: 10px;
        }

        .mode-badge.masuk {
            background: #34c38f;
            color: #fff;
        }

        .mode-badge.pulang {
            background: #f46a6a;
            color: #fff;
        }

        .datetime-display {
            color: rgba(255, 255, 255, 0.9);
            margin-top: 12px;
            font-size: 1rem;
        }

        .scan-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 50px 20px;
            background: #f5f5f5;
        }

        .scan-card {
            background: #fff;
            border-radius: 20px;
            padding: 50px 40px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
            max-width: 450px;
            width: 100%;
        }

        .scan-icon {
            width: 130px;
            height: 130px;
            border-radius: 50%;
            background: rgba(85, 110, 230, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.05);
            }
        }

        .scan-icon img {
            width: 80px;
            height: 80px;
            object-fit: contain;
        }

        .scan-text h2 {
            color: #495057;
            font-size: 1.5rem;
            margin-bottom: 10px;
        }

        .scan-text p {
            color: #74788d;
            max-width: 350px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Popup Modal Styles */
        .presence-popup {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 20px;
        }

        .presence-popup.show {
            display: flex;
        }

        .popup-card {
            background: #fff;
            border-radius: 20px;
            padding: 35px;
            max-width: 420px;
            width: 100%;
            text-align: center;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
            animation: popupIn 0.3s ease-out;
        }

        @keyframes popupIn {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(20px);
            }

            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .popup-icon {
            width: 90px;
            height: 90px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .popup-icon.success {
            background: linear-gradient(135deg, #34c38f 0%, #20b574 100%);
        }

        .popup-icon.late {
            background: linear-gradient(135deg, #f1b44c 0%, #e09b24 100%);
        }

        .popup-icon.error {
            background: linear-gradient(135deg, #f46a6a 0%, #e74c3c 100%);
        }

        .popup-icon.already {
            background: linear-gradient(135deg, #556ee6 0%, #7366ff 100%);
        }

        .popup-icon i {
            font-size: 45px;
            color: #fff;
        }

        .popup-title {
            font-size: 1.4rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .popup-title.success {
            color: #34c38f;
        }

        .popup-title.late {
            color: #f1b44c;
        }

        .popup-title.error {
            color: #f46a6a;
        }

        .popup-title.already {
            color: #556ee6;
        }

        .popup-message {
            color: #74788d;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .student-info {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
        }

        .student-photo {
            width: 70px;
            height: 70px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 12px;
            border: 3px solid #fff;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.15);
        }

        .student-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: #495057;
            margin-bottom: 10px;
        }

        .student-details {
            display: grid;
            gap: 5px;
        }

        .student-detail {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px solid #eee;
        }

        .student-detail:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: #74788d;
            font-size: 0.85rem;
        }

        .detail-value {
            color: #495057;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .time-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            margin-top: 10px;
        }

        .time-badge.success {
            background: rgba(52, 195, 143, 0.1);
            color: #34c38f;
        }

        .time-badge.late {
            background: rgba(241, 180, 76, 0.1);
            color: #f1b44c;
        }

        .late-warning {
            background: rgba(241, 180, 76, 0.1);
            border: 2px solid #f1b44c;
            border-radius: 12px;
            padding: 12px;
            margin-top: 12px;
        }

        .late-warning i {
            color: #f1b44c;
            font-size: 22px;
        }

        .late-warning .late-text {
            color: #f1b44c;
            font-weight: 700;
            font-size: 1rem;
            margin-top: 5px;
        }

        .late-warning .late-minutes {
            color: #74788d;
            font-size: 0.85rem;
        }

        .countdown-text {
            color: #adb5bd;
            font-size: 0.8rem;
            margin-top: 15px;
        }
    </style>

    <div class="rfid-container">
        <div class="header-section">

            <img src="{{ asset('assets/images/' . getSetting('logo')) }}" alt="Logo">
            <h1>{{ getSetting('web_name') }}</h1>
            <div class="mode-badge {{ $mode === 'clock-in' ? 'masuk' : 'pulang' }}">
                <i class="mdi {{ $mode === 'clock-in' ? 'mdi-login' : 'mdi-logout' }}"></i>
                Presensi {{ $mode === 'clock-in' ? 'Masuk' : 'Pulang' }}
            </div>
            <div class="datetime-display">
                <span class="date">{{ date('d-m-Y') }}</span> | <span class="time"></span>
            </div>
        </div>

        <div class="scan-section">
            <div class="scan-card">
                <div class="scan-icon">
                    <img src="{{ asset('assets/images/membership-card.png') }}" alt="RFID Card">
                </div>
                <div class="scan-text">
                    <h2>Tempelkan Kartu RFID</h2>
                    <p>Silahkan tempelkan kartu pelajar anda pada mesin scanner RFID untuk melakukan presensi
                        {{ $mode === 'clock-in' ? 'masuk' : 'pulang' }}
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Popup -->
    <div class="presence-popup" id="popup-success">
        <div class="popup-card">
            <div class="popup-icon success">
                <i class="mdi mdi-check"></i>
            </div>
            <h2 class="popup-title success">Presensi Berhasil!</h2>
            <p class="popup-message success-message"></p>
            <div class="student-info" id="student-info-success">
                <img src="" alt="Photo" class="student-photo" id="student-photo-success">
                <div class="student-name" id="student-name-success"></div>
                <div class="student-details">
                    <div class="student-detail">
                        <span class="detail-label">NIS</span>
                        <span class="detail-value" id="student-nis-success"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Jurusan</span>
                        <span class="detail-value" id="student-major-success"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Kelas</span>
                        <span class="detail-value" id="student-class-success"></span>
                    </div>
                </div>
            </div>
            <div class="time-badge success" id="time-badge-success"></div>
            <p class="countdown-text">Kembali dalam <span id="countdown-success">3</span> detik...</p>
        </div>
    </div>

    <!-- Late Popup -->
    <div class="presence-popup" id="popup-late">
        <div class="popup-card">
            <div class="popup-icon late">
                <i class="mdi mdi-clock-alert"></i>
            </div>
            <h2 class="popup-title late">Presensi Terlambat!</h2>
            <p class="popup-message late-message"></p>
            <div class="student-info" id="student-info-late">
                <img src="" alt="Photo" class="student-photo" id="student-photo-late">
                <div class="student-name" id="student-name-late"></div>
                <div class="student-details">
                    <div class="student-detail">
                        <span class="detail-label">NIS</span>
                        <span class="detail-value" id="student-nis-late"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Jurusan</span>
                        <span class="detail-value" id="student-major-late"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Kelas</span>
                        <span class="detail-value" id="student-class-late"></span>
                    </div>
                </div>
            </div>
            <div class="late-warning">
                <i class="mdi mdi-alert-circle"></i>
                <div class="late-text">TERLAMBAT</div>
                <div class="late-minutes" id="late-minutes"></div>
            </div>
            <div class="time-badge late" id="time-badge-late"></div>
            <p class="countdown-text">Kembali dalam <span id="countdown-late">3</span> detik...</p>
        </div>
    </div>

    <!-- Already Popup -->
    <div class="presence-popup" id="popup-already">
        <div class="popup-card">
            <div class="popup-icon already">
                <i class="mdi mdi-information"></i>
            </div>
            <h2 class="popup-title already">Sudah Presensi</h2>
            <p class="popup-message already-message"></p>
            <div class="student-info" id="student-info-already">
                <img src="" alt="Photo" class="student-photo" id="student-photo-already">
                <div class="student-name" id="student-name-already"></div>
                <div class="student-details">
                    <div class="student-detail">
                        <span class="detail-label">NIS</span>
                        <span class="detail-value" id="student-nis-already"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Jurusan</span>
                        <span class="detail-value" id="student-major-already"></span>
                    </div>
                    <div class="student-detail">
                        <span class="detail-label">Kelas</span>
                        <span class="detail-value" id="student-class-already"></span>
                    </div>
                </div>
            </div>
            <p class="countdown-text">Kembali dalam <span id="countdown-already">3</span> detik...</p>
        </div>
    </div>

    <!-- Error Popup -->
    <div class="presence-popup" id="popup-error">
        <div class="popup-card">
            <div class="popup-icon error">
                <i class="mdi mdi-close"></i>
            </div>
            <h2 class="popup-title error">Presensi Gagal!</h2>
            <p class="popup-message error-message"></p>
            <p class="countdown-text">Kembali dalam <span id="countdown-error">3</span> detik...</p>
        </div>
    </div>
@endsection

@push('js')
    <script>
        const MODE = '{{ $mode }}';
        const BASE_URL = $("meta[name=base-url]").attr("content");
        const CSRF_TOKEN = $("meta[name=csrf-token]").attr("content");
        const DEFAULT_PHOTO = '{{ asset("assets/images/users/default.png") }}';

        let studentId = '';
        let countdownTimer = null;

        $(function () {
            updateDateTime();
            setInterval(updateDateTime, 1000);

            window.addEventListener("keydown", async function (event) {
                if (event.key === "Enter") {
                    if (studentId.trim()) {
                        try {
                            await presence(studentId.trim());
                        } catch (err) {
                            console.error(err);
                        }
                    }
                    studentId = '';
                } else if (event.key.length === 1) {
                    studentId += event.key;
                }
            });
        });

        function updateDateTime() {
            $(".date").html(moment().format("DD-MM-YYYY"));
            $(".time").html(moment().format("HH:mm:ss"));
        }

        async function presence(uid) {
            try {
                const response = await $.ajax({
                    url: `${BASE_URL}/e-presence/rfid/presence`,
                    method: "POST",
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                    data: {
                        studentId: uid,
                        mode: MODE
                    }
                });

                handleResponse(response);
            } catch (err) {
                const errorMsg = err.responseJSON?.message || 'Terjadi kesalahan, silahkan coba lagi';
                showPopup('error', { message: errorMsg });
            }
        }

        function handleResponse(response) {
            switch (response.status) {
                case 'success':
                    showPopup('success', response);
                    break;
                case 'late':
                    showPopup('late', response);
                    break;
                case 'already':
                    showPopup('already', response);
                    break;
                case 'error':
                default:
                    showPopup('error', response);
                    break;
            }
        }

        function showPopup(type, data) {
            // Hide all popups first
            $('.presence-popup').removeClass('show');

            const popup = $(`#popup-${type}`);

            if (data.student) {
                const student = data.student;
                const photoUrl = (student.photo && student.photo !== 'null')
                    ? `${BASE_URL}/storage/${student.photo}`
                    : DEFAULT_PHOTO;

                // Set default first to avoid flickering empty image
                const imgElement = $(`#student-photo-${type}`);
                imgElement.attr('src', DEFAULT_PHOTO);

                // Then try to load the actual photo
                if (photoUrl !== DEFAULT_PHOTO) {
                    const tempImg = new Image();
                    tempImg.onload = function () {
                        imgElement.attr('src', photoUrl);
                    }
                    tempImg.onerror = function () {
                        imgElement.attr('src', DEFAULT_PHOTO);
                    }
                    tempImg.src = photoUrl;
                }

                $(`#student-name-${type}`).text(student.name);
                $(`#student-nis-${type}`).text(student.nis || '-');
                $(`#student-major-${type}`).text(student.major || '-');
                $(`#student-class-${type}`).text(student.class || '-');

                if (type === 'success' || type === 'late') {
                    $(`#time-badge-${type}`).html(`<i class="mdi mdi-clock-outline"></i> ${student.time}`);
                }

                if (type === 'late' && data.late_minutes) {
                    $('#late-minutes').text(`${data.late_minutes} menit`);
                }
            }

            $(`.${type}-message`).text(data.message || '');

            popup.addClass('show');

            // Start countdown
            startCountdown(type);
        }

        function startCountdown(type) {
            let count = 3;
            const countdownEl = $(`#countdown-${type}`);

            if (countdownTimer) {
                clearInterval(countdownTimer);
            }

            countdownEl.text(count);

            countdownTimer = setInterval(() => {
                count--;
                countdownEl.text(count);

                if (count <= 0) {
                    clearInterval(countdownTimer);
                    window.location.href = `${BASE_URL}/e-presence/rfid`;
                }
            }, 1000);
        }
    </script>
@endpush