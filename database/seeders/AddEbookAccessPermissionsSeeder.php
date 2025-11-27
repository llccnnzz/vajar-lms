<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class AddEbookAccessPermissionsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create new permissions
        $permissions = [
            // Admin permissions
            'manage-ebook-access',
            'approve-ebook-access',
            'reject-ebook-access',
            
            // Student permissions
            'read-student-ebooks',
            'request-student-ebooks',
            
            // Teacher permissions
            'read-teacher-ebooks',
            'request-teacher-ebooks',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // Assign permissions to roles
        $this->assignPermissionsToRoles();
    }

    private function assignPermissionsToRoles()
    {
        // Developer role - all permissions
        $developer = Role::where('name', 'Developer')->first();
        if ($developer) {
            $developer->givePermissionTo([
                'manage-ebook-access',
                'approve-ebook-access',
                'reject-ebook-access',
                'read-student-ebooks',
                'request-student-ebooks',
                'read-teacher-ebooks',
                'request-teacher-ebooks',
            ]);
        }

        // Administrator role - admin permissions
        $administrator = Role::where('name', 'Administrator')->first();
        if ($administrator) {
            $administrator->givePermissionTo([
                'manage-ebook-access',
                'approve-ebook-access',
                'reject-ebook-access',
            ]);
        }

        // Guru role - teacher permissions
        $guru = Role::where('name', 'Guru')->first();
        if ($guru) {
            $guru->givePermissionTo([
                'read-teacher-ebooks',
                'request-teacher-ebooks',
            ]);
        }

        // Siswa role - student permissions
        $siswa = Role::where('name', 'Siswa')->first();
        if ($siswa) {
            $siswa->givePermissionTo([
                'read-student-ebooks',
                'request-student-ebooks',
            ]);
        }
    }
}
