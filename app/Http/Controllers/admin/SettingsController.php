<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SettingsController extends Controller
{
    public $data = [];


    public function add()
    {
        $this->data['settings'] = Setting::pluck('field_value', 'field_name')->toArray();
        return view('admin.settings.add', $this->data);
    }

    public function save(Request $request)
    {
        $settingsData = $request->all();
        if ($request->hasFile('site_logo')) {
            $existingLogo = Setting::where('field_name', 'site_logo')->first();
            if ($existingLogo && Storage::disk('public')->exists('uploads/logo/' . $existingLogo->field_value)) {
                Storage::disk('public')->delete('uploads/logo/' . $existingLogo->field_value);
            }
            $siteLogo = $request->file('site_logo');
            $extension = $siteLogo->getClientOriginalExtension();
            $filename = time() . '.' . $extension;
            Storage::disk('public')->put('uploads/logo/' . $filename, file_get_contents($siteLogo));
            $settingsData['site_logo'] = $filename;
        }

        foreach ($settingsData as $fieldName => $fieldValue) {
            Setting::updateOrInsert(
                ['field_name' => $fieldName],
                ['field_value' => $fieldValue],
            );
        }

        return redirect()->route('setting.add')->with(['success' => config('constants.FLASH_REC_ADD_1')]);
    }
}
