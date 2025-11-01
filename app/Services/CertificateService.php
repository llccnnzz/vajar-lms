<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use App\Models\TeachingMaterial;
use App\Models\VideoCourseProgress;
use Carbon\Carbon;
use Intervention\Image\Facades\Image;

class CertificateService
{
    /**
     * Generate certificate for student
     */
    public function generateCertificate(Student $student, TeachingMaterial $teachingMaterial)
    {
        // Check if certificate already exists
        $certificate = Certificate::where('student_id', $student->id)
            ->where('teaching_material_id', $teachingMaterial->id)
            ->first();

        if (!$certificate) {
            // Create new certificate record
            $certificate = Certificate::create([
                'student_id' => $student->id,
                'teaching_material_id' => $teachingMaterial->id,
                'certificate_number' => Certificate::generateCertificateNumber(),
                'student_name' => $student->name,
                'teaching_material_name' => $teachingMaterial->name,
                'completion_date' => now(),
            ]);
        }

        $certificateImage = $this->createCertificateImage($certificate);
        $image = new \Imagick();
        $image->readImageBlob($certificateImage);
        $image->setImageFormat('pdf');

        // Generate PDF certificate
        return $image->getImageBlob();
    }

    /**
     * Create certificate image from template
     */
    protected function createCertificateImage(Certificate $certificate)
    {
        // Load template image
        $templatePath = public_path('assets/images/certificate-template.png');
        $img = Image::make($templatePath);

        // Write certificate number at top (adjust coordinates based on template)
        $img->text($certificate->certificate_number, 800, 442, function($font) {
            $fontPath = public_path('assets/fonts/MontserratSemiBold.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            $font->size(39);
            $font->color('#000000');
            $font->align('left');
        });

        // Write student name in center (adjust coordinates based on template)
        $img->text($certificate->student_name, 1000, 680, function($font) use ($certificate) {
            $fontPath = public_path('assets/fonts/BrittanySignature.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }

            if (strlen($certificate->student_name) > 58) {
                $font->size(60);
            } elseif (strlen($certificate->student_name) > 30) {
                $font->size(80);
            } else {
                $font->size(120);
            }

            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        // Write teaching material info and completion date
        $img->text($certificate->teaching_material_name, 1000, 940, function($font) use ($certificate) {
            $fontPath = public_path('assets/fonts/MontserratSemiBold.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            if (strlen($certificate->teaching_material_name) > 60) {
                $font->size(35);
            } else {
                $font->size(45);
            }
            $font->color('#000000');
            $font->align('center');
        });

        // Write teaching material info and completion date
        $img->text(Carbon::parse($certificate->completion_date)->locale('id')->isoFormat('D MMMM Y'), 1000, 1080, function($font) {
            $fontPath = public_path('assets/fonts/MontserratSemiBold.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            $font->size(45);
            $font->color('#000000');
            $font->align('center');
        });

        // Return encoded image
        return $img->encode('png');
    }

    /**
     * Check if student is eligible for certificate
     */
    public function checkIfEligible(Student $student, TeachingMaterial $teachingMaterial): bool
    {
        // Check if teaching material has video courses
        $totalVideos = $teachingMaterial->videoCourseDetails()->count();

        if ($totalVideos == 0) {
            return false;
        }

        // Check if all videos in this teaching material are completed
        $completedVideos = VideoCourseProgress::where('student_id', $student->id)
            ->whereIn('video_course_detail_id', $teachingMaterial->videoCourseDetails()->pluck('id'))
            ->where('is_watched', true)
            ->count();

        return $completedVideos >= $totalVideos;
    }
}

