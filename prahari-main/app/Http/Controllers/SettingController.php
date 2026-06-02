<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Hash;


class SettingController extends Controller
{
    public function index()
    {
        // Load all settings into a key-value array for the view
        $settings = Setting::pluck('value', 'key')->toArray();
        return view('admin.settings', compact('settings'));
    }

    public function saveAll(Request $request)
    {
        \Illuminate\Support\Facades\Log::info('SettingController@saveAll: Started.', [
            'settings' => $request->input('settings'),
            'has_profile' => $request->has('profile'),
            'profile_keys' => $request->has('profile') ? array_keys($request->input('profile')) : [],
        ]);

        $settings = $request->input('settings', []);

        foreach ($settings as $key => $value) {
            try {
                $created = Setting::updateOrCreate(
                    ['key' => $key],
                    ['value' => $value]
                );
                \Illuminate\Support\Facades\Log::info("Setting saved: {$key} = {$value}", ['success' => (bool)$created]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error("Failed to save setting {$key}: " . $e->getMessage());
                throw $e;
            }
        }

        // Handle profile updates
        if ($request->has('profile')) {
            $profileData = $request->input('profile');
            $user = auth()->user();

            $user->update($profileData);
        }

        // Handle password change
        if ($request->filled('current_password') && $request->filled('new_password')) {
            $user = auth()->user();
            if (Hash::check($request->current_password, $user->password)) {
                $user->update(['password' => Hash::make($request->new_password)]);
            } else {
                return response()->json(['message' => 'Current password is incorrect.'], 400);
            }
        }

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            $user = auth()->user();
            $image = $request->file('profile_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->storeAs('profile_images', $imageName, 'public');
            $user->update(['profile_image' => 'profile_images/' . $imageName]);
        }

        return response()->json(['message' => 'Settings saved successfully!']);
    }
}
