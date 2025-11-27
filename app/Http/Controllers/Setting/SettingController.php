<?php

namespace App\Http\Controllers\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\SettingRequest;
use App\Models\MenuLabel;
use App\Models\Setting;
use Carbon\Carbon;
use Illuminate\Http\Request;
use File;

class SettingController extends Controller
{
    public function index()
    {
        $data = [
            'title' => 'Pengaturan',
            'mods' => 'setting',
        ];
        $settings = Setting::all();
        $settingsGrouped = [];

        foreach ($settings as $setting) $settingsGrouped[$setting->groups][] = $setting;
        $data['settingsGrouped'] = $settingsGrouped;
        
        // Load menu labels for settings page
        $data['menuLabels'] = MenuLabel::orderBy('id')->get();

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
            
            // Paired slugs mapping: when "data-*" is updated, also update "*"
            $pairedSlugs = [
                'data-jabatan' => 'jabatan',
                'data-jurusan' => 'jurusan',
                'data-kelas' => 'kelas',
                'data-guru' => 'guru',
                'data-siswa' => 'siswa',
            ];
            
            foreach ($customNames as $id => $customName) {
                $customName = !empty($customName) ? $customName : null;
                
                // Update the label
                $menuLabel = MenuLabel::find($id);
                if ($menuLabel) {
                    $menuLabel->update(['custom_name' => $customName]);
                    
                    // Auto-sync paired label
                    if (isset($pairedSlugs[$menuLabel->slug]) && $customName !== null) {
                        $pairedSlug = $pairedSlugs[$menuLabel->slug];
                        MenuLabel::where('slug', $pairedSlug)->update([
                            'custom_name' => $customName
                        ]);
                    }
                }
            }

            // Clear all caches
            MenuLabel::clearCache();
            \Artisan::call('cache:clear');
            \Artisan::call('view:clear');

            return redirect()->back()->with('success', 'Menu labels berhasil diupdate');
        } catch (\Exception $e) {
            return redirect()->route('settings')->with('error', 'Gagal update menu labels: ' . $e->getMessage());
        }
    }
}
