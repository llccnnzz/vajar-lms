<?php

namespace Database\Seeders;

use App\Models\MenuLabel;
use Illuminate\Database\Seeder;

class MenuLabelSeeder extends Seeder
{
    public function run()
    {
        $menuLabels = [
            [
                'slug' => 'master-data',
                'default_name' => 'Master Data',
                'custom_name' => null,
            ],
            [
                'slug' => 'data-jabatan',
                'default_name' => 'Data Jabatan',
                'custom_name' => null,
            ],
            [
                'slug' => 'data-jurusan',
                'default_name' => 'Data Jurusan',
                'custom_name' => null,
            ],
            [
                'slug' => 'data-kelas',
                'default_name' => 'Data Kelas',
                'custom_name' => null,
            ],
            [
                'slug' => 'data-guru',
                'default_name' => 'Data Guru',
                'custom_name' => null,
            ],
            [
                'slug' => 'data-siswa',
                'default_name' => 'Data Siswa',
                'custom_name' => null,
            ],

            [
                'slug' => 'jabatan',
                'default_name' => 'Jabatan',
                'custom_name' => null,
            ],
            [
                'slug' => 'jurusan',
                'default_name' => 'Jurusan',
                'custom_name' => null,
            ],
            [
                'slug' => 'kelas',
                'default_name' => 'Kelas',
                'custom_name' => null,
            ],
            [
                'slug' => 'guru',
                'default_name' => 'Guru',
                'custom_name' => null,
            ],
            [
                'slug' => 'siswa',
                'default_name' => 'Siswa',
                'custom_name' => null,
            ],
        ];

        foreach ($menuLabels as $label) {
            MenuLabel::updateOrCreate(
                ['slug' => $label['slug']],
                $label
            );
        }

        $this->command->info('Menu labels seeded successfully!');
    }
}
