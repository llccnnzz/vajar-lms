<?php

namespace App\Services;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Student;
use App\Models\VideoCourseProgress;
use Intervention\Image\Facades\Image;

class CertificateService
{
    /**
     * Generate certificate for student
     */
    public function generateCertificate(Student $student, Course $course)
    {
        // Check if certificate already exists
        $certificate = Certificate::where('student_id', $student->id)
            ->where('course_id', $course->id)
            ->first();

        if (!$certificate) {
            // Create new certificate record
            $certificate = Certificate::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'certificate_number' => Certificate::generateCertificateNumber(),
                'student_name' => $student->name,
                'course_name' => $course->subject->name . ' - ' . $course->classGroup->name,
                'completion_date' => now(),
            ]);
        }

        // Generate PNG certificate
        return $this->createCertificateImage($certificate);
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
        $img->text("No : {$certificate->certificate_number}", 650, 275, function($font) {
            $fontPath = public_path('assets/fonts/Arial.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            $font->size(24);
            $font->color('#000000');
            $font->align('center');
        });

        // Write student name in center (adjust coordinates based on template)
        $img->text($certificate->student_name, 650, 520, function($font) {
            $fontPath = public_path('assets/fonts/Arial.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            $font->size(48);
            $font->color('#000000');
            $font->align('center');
            $font->valign('middle');
        });

        // Write course info and completion date
        $completionText = "Yang sudah menyelesaikan Training\n\npada :\n\n{$certificate->course_name}\n\n{$certificate->completion_date->format('d/m/Y')}";

        $img->text($completionText, 650, 650, function($font) {
            $fontPath = public_path('assets/fonts/Arial.ttf');
            if (file_exists($fontPath)) {
                $font->file($fontPath);
            }
            $font->size(20);
            $font->color('#000000');
            $font->align('center');
        });

        // Return encoded image
        return $img->encode('png');
    }

    /**
     * Check if student is eligible for certificate
     */
    public function checkIfEligible(Student $student, Course $course): bool
    {
        // Get all teaching materials with video courses for this course
        $teachingMaterials = $course->teachingMaterial()
            ->whereHas('videoCourseDetails')
            ->get();

        if ($teachingMaterials->isEmpty()) {
            return false;
        }

        // Check if all videos in all teaching materials are completed
        foreach ($teachingMaterials as $material) {
            $totalVideos = $material->videoCourseDetails()->count();
            $completedVideos = VideoCourseProgress::where('student_id', $student->id)
                ->whereIn('video_course_detail_id', $material->videoCourseDetails()->pluck('id'))
                ->where('is_watched', true)
                ->count();

            if ($completedVideos < $totalVideos) {
                return false;
            }
        }

        return true;
    }
}

