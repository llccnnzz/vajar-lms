<?php

namespace App\Http\Controllers\EPresence;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\PresenceToken;
use App\Models\Student;
use App\Models\StudyYear;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EPresenceController extends Controller
{
    public function indexQrClockIn()
    {

        $data = [
            'title' => 'E-Presensi Masuk'
        ];

        return view('e-presence.index-qr-clock-in', $data);
    }

    public function indexQrClockOut()
    {

        $data = [
            'title' => 'E-Presensi Pulang'
        ];

        return view('e-presence.index-qr-clock-out', $data);
    }

    public function getPresenceQr(Request $request)
    {
        if ($request->code == getSetting('presence_entry_code')) {
            return response()->json([
                'qrs' => $this->generatePresenceQR()
            ]);
        } else {
            return response()->json([
                'message' => 'Gagal melakukan verifikasi terhadap kode masuk ! Kode masuk salah'
            ], 500);
        }
    }

    public function indexRfid()
    {
        $data = [
            'title' => 'E-Presensi RFID'
        ];
        return view('e-presence.index-rfid', $data);
    }

    public function presenceRfid(Request $request)
    {
        $student = Student::where('identity_number', $request->studentId)->first();

        if (!$student) {
            return response()->json([
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $attendance = Attendance::where('student_id', $student->id)->where('date', Carbon::today())->first();

        if (!$attendance) {
            $activeStudyYear = StudyYear::where('status', true)->first();

            Attendance::create([
                'type' => 'school',
                'student_id' => $student->id,
                'study_year_id' => $activeStudyYear->id,
                'semester' => $activeStudyYear->semester,
                'checkin' => Carbon::now(),
                'date' => Carbon::now(),
                'status' => 'present',
                'description' => 'Absensi masuk RFID'
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Berhasil melakukan absensi',
            'student' => $student
        ]);
    }

    public function refreshToken(Request $request)
    {
        if ($request->code == getSetting('presence_entry_code')) {

            PresenceToken::all()->each(function($token) {
                $token->token = Str::random(16);
                $token->save();
            });

            return response()->json([
                'message' => 'Berhasil mengupdate token QR'
            ]);

        } else {
            return response()->json([
                'message' => 'Gagal melakukan verifikasi terhadap kode masuk ! Kode masuk salah'
            ], 500);
        }
    }

    private function generatePresenceQR()
    {
        $presenceTokenA = PresenceToken::where('type', 'a')->first();
        $presenceTokenB = PresenceToken::where('type', 'b')->first();

        return [
            'a' => base64_encode(QrCode::format('png')->size(250)->generate('a|' . date('d-m-Y') . '|' . $presenceTokenA->token)),
            'b' => base64_encode(QrCode::format('png')->size(250)->generate('b|' . date('d-m-Y') . '|' . $presenceTokenB->token))
        ];
    }
}
