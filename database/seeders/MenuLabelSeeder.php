<?php

namespace Database\Seeders;

use App\Models\MenuLabel;
use Illuminate\Database\Seeder;

class MenuLabelSeeder extends Seeder
{
    public function run()
    {
        $menuLabels = [
            // Home Section
            [
                'slug' => 'dashboard',
                'default_name' => 'Dashboard',
                'custom_name' => null,
            ],
            
            // Master Data Section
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
            
            // Pelajaran Section
            [
                'slug' => 'pelajaran',
                'default_name' => 'Pelajaran',
                'custom_name' => null,
            ],
            [
                'slug' => 'mata-pelajaran',
                'default_name' => 'Mata Pelajaran',
                'custom_name' => null,
            ],
            [
                'slug' => 'tahun-ajaran',
                'default_name' => 'Tahun Ajaran',
                'custom_name' => null,
            ],
            
            // Other Main Menus
            [
                'slug' => 'shift',
                'default_name' => 'Shift',
                'custom_name' => null,
            ],
            [
                'slug' => 'kelas-siswa',
                'default_name' => 'Kelas Siswa',
                'custom_name' => null,
            ],
            [
                'slug' => 'course',
                'default_name' => 'Course',
                'custom_name' => null,
            ],
            
            // E-Library Section
            [
                'slug' => 'e-library',
                'default_name' => 'E-Library',
                'custom_name' => null,
            ],
            [
                'slug' => 'library-dashboard',
                'default_name' => 'Dashboard',
                'custom_name' => null,
            ],
            [
                'slug' => 'kategori-buku',
                'default_name' => 'Kategori Buku',
                'custom_name' => null,
            ],
            [
                'slug' => 'buku',
                'default_name' => 'Buku',
                'custom_name' => null,
            ],
            [
                'slug' => 'peminjaman-buku',
                'default_name' => 'Peminjaman',
                'custom_name' => null,
            ],
            [
                'slug' => 'pengaturan-library',
                'default_name' => 'Pengaturan',
                'custom_name' => null,
            ],
            
            // E-Book Section
            [
                'slug' => 'e-book',
                'default_name' => 'E-Book',
                'custom_name' => null,
            ],
            [
                'slug' => 'ebook-dashboard',
                'default_name' => 'Dashboard',
                'custom_name' => null,
            ],
            [
                'slug' => 'kategori-ebook',
                'default_name' => 'Kategori E-Book',
                'custom_name' => null,
            ],
            [
                'slug' => 'ebook',
                'default_name' => 'E-Book',
                'custom_name' => null,
            ],
            [
                'slug' => 'manajemen-akses-ebook',
                'default_name' => 'Manajemen Akses',
                'custom_name' => null,
            ],
            [
                'slug' => 'pengaturan-ebook',
                'default_name' => 'Pengaturan',
                'custom_name' => null,
            ],
            [
                'slug' => 'katalog-ebook',
                'default_name' => 'Katalog E-Book',
                'custom_name' => null,
            ],
            [
                'slug' => 'akses-saya-ebook',
                'default_name' => 'Akses Saya',
                'custom_name' => null,
            ],
            
            // Presensi Siswa Section
            [
                'slug' => 'presensi-siswa',
                'default_name' => 'Presensi Siswa',
                'custom_name' => null,
            ],
            [
                'slug' => 'presensi-kelas-ajar',
                'default_name' => 'Presensi Kelas Ajar',
                'custom_name' => null,
            ],
            [
                'slug' => 'presensi-sekolah',
                'default_name' => 'Presensi Sekolah',
                'custom_name' => null,
            ],
            
            // Nilai Siswa Section
            [
                'slug' => 'nilai-siswa',
                'default_name' => 'Nilai Siswa',
                'custom_name' => null,
            ],
            [
                'slug' => 'nilai-semester',
                'default_name' => 'Nilai Semester',
                'custom_name' => null,
            ],
            
            // Communication
            [
                'slug' => 'pengumuman',
                'default_name' => 'Pengumuman',
                'custom_name' => null,
            ],
            [
                'slug' => 'wa-gateway',
                'default_name' => 'WA Gateway',
                'custom_name' => null,
            ],
            
            // Management Users Section
            [
                'slug' => 'management-users',
                'default_name' => 'Management Users',
                'custom_name' => null,
            ],
            [
                'slug' => 'users',
                'default_name' => 'Users',
                'custom_name' => null,
            ],
            [
                'slug' => 'roles',
                'default_name' => 'Roles',
                'custom_name' => null,
            ],
            
            // Settings Section
            [
                'slug' => 'settings',
                'default_name' => 'Settings',
                'custom_name' => null,
            ],
            [
                'slug' => 'setup-aplikasi',
                'default_name' => 'Setup Aplikasi',
                'custom_name' => null,
            ],
            [
                'slug' => 'setup-hari-libur',
                'default_name' => 'Setup Hari Libur',
                'custom_name' => null,
            ],
            
            // Teacher Classroom Menus
            [
                'slug' => 'home-classroom',
                'default_name' => 'Home',
                'custom_name' => null,
            ],
            [
                'slug' => 'video-conference',
                'default_name' => 'Video Conference',
                'custom_name' => null,
            ],
            [
                'slug' => 'broadcast-wa',
                'default_name' => 'Broadcast WA',
                'custom_name' => null,
            ],
            [
                'slug' => 'absensi-kelas',
                'default_name' => 'Absensi Kelas',
                'custom_name' => null,
            ],
            [
                'slug' => 'kompetensi-dasar',
                'default_name' => 'Kompetensi Dasar',
                'custom_name' => null,
            ],
            [
                'slug' => 'rpp',
                'default_name' => 'RPP',
                'custom_name' => null,
            ],
            [
                'slug' => 'kejadian-siswa',
                'default_name' => 'Kejadian Siswa',
                'custom_name' => null,
            ],
            [
                'slug' => 'materi-bahan-ajar',
                'default_name' => 'Materi / Bahan Ajar',
                'custom_name' => null,
            ],
            [
                'slug' => 'daftar-siswa-kelas',
                'default_name' => 'Daftar Siswa Kelas',
                'custom_name' => null,
            ],
            [
                'slug' => 'ujian-tugas',
                'default_name' => 'Ujian dan Tugas',
                'custom_name' => null,
            ],
            [
                'slug' => 'penilaian-pengetahuan',
                'default_name' => 'Pengetahuan',
                'custom_name' => null,
            ],
            [
                'slug' => 'penilaian-keterampilan',
                'default_name' => 'Keterampilan',
                'custom_name' => null,
            ],
            [
                'slug' => 'penilaian-semester',
                'default_name' => 'Semester',
                'custom_name' => null,
            ],
            [
                'slug' => 'penilaian-quiz',
                'default_name' => 'Penilaian Quiz',
                'custom_name' => null,
            ],
            [
                'slug' => 'quiz',
                'default_name' => 'Quiz',
                'custom_name' => null,
            ],
            [
                'slug' => 'monitor-aktifitas',
                'default_name' => 'Monitor Aktifitas',
                'custom_name' => null,
            ],
            [
                'slug' => 'pengaturan-kelas',
                'default_name' => 'Pengaturan Kelas',
                'custom_name' => null,
            ],
            [
                'slug' => 'keluar-kelas',
                'default_name' => 'Keluar Kelas',
                'custom_name' => null,
            ],
        ];

        foreach ($menuLabels as $label) {
            MenuLabel::updateOrCreate(
                ['slug' => $label['slug']],
                $label
            );
        }

        $this->command->info('Menu labels seeded successfully! Total: ' . count($menuLabels) . ' labels.');
    }
}
