<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\MenuLabel;
use App\Models\Setting;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;

class SettingController extends Controller
{
    public function index()
    {
        $data = [
            'title' => getMenuLabel('setup-aplikasi'),
            'mods' => 'setting',
        ];
        $settings = Setting::all();
        $settingsGrouped = [];

        foreach ($settings as $setting) $settingsGrouped[$setting->groups][] = $setting;
        $data['settingsGrouped'] = $settingsGrouped;

        // Load menu labels for settings page - grouped by admin and teacher
        $allMenuLabels = MenuLabel::orderBy('id')->get();

        // Define teacher classroom menu slugs
        $teacherSlugs = [
            'home-classroom',
            'video-conference',
            'broadcast-wa',
            'absensi-kelas',
            'kompetensi-dasar',
            'rpp',
            'kejadian-siswa',
            'materi-bahan-ajar',
            'daftar-siswa-kelas',
            'ujian-tugas',
            'penilaian-pengetahuan',
            'penilaian-keterampilan',
            'penilaian-semester',
            'penilaian-quiz',
            'quiz',
            'monitor-aktifitas',
            'pengaturan-kelas',
            'keluar-kelas',
        ];

        // Split menu labels
        $data['adminMenuLabels'] = $allMenuLabels->whereNotIn('slug', $teacherSlugs)->values();
        $data['teacherMenuLabels'] = $allMenuLabels->whereIn('slug', $teacherSlugs)->values();

        return view($this->defaultLayout, $data);
    }

    public function edit(Setting $setting)
    {
        $data = [
            'title' => 'Edit Setting',
            'mod'   => 'setting',
            'settings' =>$setting,
            'action' => route('settings.update', ['setting' => hashId($setting->id)])
        ];
        return view($this->defaultLayout('setting.form'), $data);
    }

    public function update(SettingRequest $request, Setting $setting)
    {
        try {
             $path = 'assets/images/';
                $fileName = $setting->value;
                if ($request->file('value') != null) {
                    if ($fileName != 'logo.png' || $fileName != 'favicon.png') {
                        File::delete($path . $fileName);
                    }
                    $fileName = $request->file('value')->getClientOriginalName();
                    $request->file('value')->move(public_path($path), $fileName);
                }
           $setting->update([
                'value' => $setting->groups == 'Image' ? $fileName : $request->value,
                'updated_at' => Carbon::now()
           ]);
            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function updateStatus(Setting $setting)
    {
        try {
            $setting->update([
                'value' => $setting->value == 'Y' ? 'N' : 'Y'
            ]);
            return response()->json([
                'message' => 'Data telah diupdate'
            ]);
        } catch(Exception $e){
            return response()->json([
                'message' => $e->getMessage(),
                'trace' => $e->getTrace()
            ]);
        }
    }

    public function updateMenuLabels(Request $request)
    {
        try {
            $customNames = $request->input('custom_name', []);

            // Update menu labels
            // No need for paired slugs anymore since content titles use the same sidebar slugs
            foreach ($customNames as $id => $customName) {
                // Convert empty string to null to use default name
                $customName = (is_string($customName) && trim($customName) === '') ? null : $customName;

                $menuLabel = MenuLabel::find($id);
                if ($menuLabel) {
                    $menuLabel->update(['custom_name' => $customName]);
                }
            }

            // Clear menu label caches
            MenuLabel::clearCache();
            Artisan::call('cache:clear');
            // NOTE: view:clear dihapus karena menyebabkan race condition
            // Menu labels tidak memerlukan view cache clear, hanya data cache

            return redirect()->back()->with('success', 'Menu labels berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('settings')->with('error', 'Gagal update menu labels: ' . $e->getMessage());
        }
    }
}
