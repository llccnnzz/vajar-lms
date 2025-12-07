<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $schoolLevel = env('SCHOOL_LEVEL', 'SMK');

        // Essential seeders - always run
        $this->call([
            PermissionSeeder::class,
            RoleSeeder::class,
            CoreCompetenceSeeder::class,
            DegreeSeeder::class,
            MajorSeeder::class,
            StudyYearSeeder::class,
            PositionSeeder::class,
            UserSeeder::class,
            HolidaySettingSeeder::class,
            ShiftSeeder::class,
            SettingSeeder::class,
            MenuLabelSeeder::class,
            EbookSettingSeeder::class,
            AddEbookAccessPermissionsSeeder::class,
        ]);

        // Sample data seeders - only run for SMK (demo/testing purposes)
        // For SD/SMP/SMA, schools should add their own data via admin panel
        if ($schoolLevel === 'SMK') {
            $this->call([
                ClassGroupSeeder::class,
                StudentSeeder::class,
                TeacherSeeder::class,
                SubjectSeeder::class,
                StudentClassSeeder::class,
                CourseSeeder::class,
                BasicCompetenceSeeder::class,
                AssignmentSeeder::class,
                AssignmentAttachmentSeeder::class,
                NotificationSeeder::class,
                PresenceTokenSeeder::class,
                TeachingMaterialSeeder::class,
                SemesterAssessmentSeeder::class,
                AssignmentDetailSeeder::class,
                AttendanceSeeder::class,
            ]);
        }
    }
}
