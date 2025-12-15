<?php

namespace App\Http\Controllers\EPresence;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\PresenceToken;
use App\Models\Shift;
use App\Models\Student;
use App\Models\StudentClass;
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

    /**
     * RFID Selection Page - Shows Masuk/Pulang options
     */
    public function indexRfidSelection()
    {
        $shifts = Shift::where('status', true)->get();
        $now = Carbon::now()->format('H:i'); // Compare as string H:i or use time comparison

        // Filter shifts active for entry
        $entryShifts = $shifts->filter(function ($shift) use ($now) {
            // Check if current time is within entry window
            // Assuming start_time_entry and last_time_entry are Time formatted strings/objects
            // We'll compare strings lexicographically which is safe for 24h format "08:00" etc
            $start = Carbon::parse($shift->start_time_entry)->format('H:i');
            $end = Carbon::parse($shift->last_time_entry)->format('H:i');
            return $now >= $start && $now <= $end;
        });

        // Filter shifts active for exit
        $exitShifts = $shifts->filter(function ($shift) use ($now) {
            $start = Carbon::parse($shift->start_time_exit)->format('H:i');
            $end = Carbon::parse($shift->last_time_exit)->format('H:i');
            return $now >= $start && $now <= $end;
        });

        // If no active shifts, you might want to show all or specific logic?
        // For now let's just pass the filtered lists. 
        // If empty, the user will see "Tidak ada shift aktif" as per view logic

        $data = [
            'title' => 'E-Presensi RFID',
            'shifts' => $shifts, // Keep original mainly for debug if needed, but view should use new vars
            'entryShifts' => $entryShifts,
            'exitShifts' => $exitShifts
        ];

        return view('e-presence.index-rfid-selection', $data);
    }

    /**
     * RFID Clock-In Page
     */
    public function indexRfidClockIn()
    {
        $shifts = Shift::where('status', true)->get();

        $data = [
            'title' => 'E-Presensi RFID - Masuk',
            'mode' => 'clock-in',
            'shifts' => $shifts
        ];

        return view('e-presence.index-rfid', $data);
    }

    /**
     * RFID Clock-Out Page
     */
    public function indexRfidClockOut()
    {
        $shifts = Shift::where('status', true)->get();

        $data = [
            'title' => 'E-Presensi RFID - Pulang',
            'mode' => 'clock-out',
            'shifts' => $shifts
        ];

        return view('e-presence.index-rfid', $data);
    }

    /**
     * Legacy RFID page - redirects to selection
     */
    public function indexRfid()
    {
        return redirect('/e-presence/rfid');
    }

    /**
     * Process RFID Presence
     */
    public function presenceRfid(Request $request)
    {
        $student = Student::with([
            'major',
            'studentClass' => function ($query) {
                $query->whereHas('studyYear', function ($q) {
                    $q->where('status', true);
                })->with(['classGroup', 'shift']);
            }
        ])->where('uid', $request->studentId)->first();

        if (!$student) {
            return response()->json([
                'status' => 'error',
                'message' => 'Siswa tidak ditemukan'
            ], 404);
        }

        $mode = $request->mode ?? 'clock-in';
        $now = Carbon::now();
        $activeStudyYear = StudyYear::where('status', true)->first();

        // Get student's current class and shift
        $currentClass = $student->studentClass->first();
        $shift = $currentClass?->shift;
        $classGroup = $currentClass?->classGroup;

        // Prepare student data for response
        $studentData = [
            'name' => $student->name,
            'nis' => $student->identity_number,
            'major' => $student->major?->name ?? '-',
            'class' => $classGroup?->name ?? '-',
            'photo' => $student->photo,
            'time' => $now->format('H:i:s'),
            'date' => $now->format('d-m-Y')
        ];

        if ($mode === 'clock-in') {
            // Check if already checked in today
            $attendance = Attendance::where('student_id', $student->id)
                ->where('date', Carbon::today())
                ->where('type', 'school')
                ->first();

            if ($attendance) {
                return response()->json([
                    'status' => 'already',
                    'message' => 'Siswa sudah melakukan presensi masuk hari ini',
                    'student' => $studentData,
                    'checkin_time' => Carbon::parse($attendance->checkin)->format('H:i:s')
                ]);
            }

            // Check if late
            $isLate = false;
            $lateMinutes = 0;

            // Find active shift based on time or fallback to assigned shift
            $activeSwitchShift = Shift::where('status', true)
                ->get()
                ->filter(function ($s) use ($now) {
                    $start = Carbon::parse($s->start_time_entry)->format('H:i');
                    $end = Carbon::parse($s->last_time_entry)->format('H:i');
                    $currentTime = $now->format('H:i');
                    return $currentTime >= $start && $currentTime <= $end;
                })->first();

            // Should use active available shift if found, otherwise assigned shift
            $referenceShift = $activeSwitchShift ?? $shift;

            // Check if late
            $isLate = false;
            $lateMinutes = 0;

            if ($referenceShift) {
                // If we found a dynamic shift, we should ideally check against IT.
                // However, if the student is supposedly in Shift 1 but comes in Shift 2 window,
                // do we count them as "Present" for Shift 1?
                // The prompt says "harusnya kan mendetect shif yang kedua bukan pertama"
                // implying we should validate against the CURRENTLY ACTIVE shift.

                $lastTimeEntry = Carbon::parse($referenceShift->last_time_entry);
                $todayLastEntry = Carbon::today()->setTimeFrom($lastTimeEntry);

                if ($now->gt($todayLastEntry)) {
                    $isLate = true;
                    $lateMinutes = $now->diffInMinutes($todayLastEntry);
                }
            }

            // Create attendance record
            Attendance::create([
                'type' => 'school',
                'student_id' => $student->id,
                'study_year_id' => $activeStudyYear->id,
                'semester' => $activeStudyYear->semester,
                'checkin' => $now,
                'date' => Carbon::today(),
                'status' => $isLate ? 'late' : 'present',
                'description' => $isLate
                    ? 'Terlambat ' . $lateMinutes . ' menit (RFID)'
                    : 'Presensi masuk RFID'
            ]);

            if ($isLate) {
                return response()->json([
                    'status' => 'late',
                    'message' => 'Presensi berhasil - TERLAMBAT ' . $lateMinutes . ' menit',
                    'student' => $studentData,
                    'late_minutes' => $lateMinutes
                ]);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Presensi masuk berhasil',
                'student' => $studentData
            ]);

        } else {
            // Clock-out mode
            $attendance = Attendance::where('student_id', $student->id)
                ->where('date', Carbon::today())
                ->where('type', 'school')
                ->first();

            if (!$attendance) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Siswa belum melakukan presensi masuk hari ini'
                ], 400);
            }

            if ($attendance->checkout) {
                return response()->json([
                    'status' => 'already',
                    'message' => 'Siswa sudah melakukan presensi pulang hari ini',
                    'student' => $studentData,
                    'checkout_time' => Carbon::parse($attendance->checkout)->format('H:i:s')
                ]);
            }

            $attendance->update([
                'checkout' => $now,
                'description' => $attendance->description . ' | Pulang RFID'
            ]);

            return response()->json([
                'status' => 'success',
                'message' => 'Presensi pulang berhasil',
                'student' => $studentData
            ]);
        }
    }

    public function refreshToken(Request $request)
    {
        if ($request->code == getSetting('presence_entry_code')) {

            PresenceToken::all()->each(function ($token) {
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
