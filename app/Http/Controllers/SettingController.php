<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StoreSettingRequest;
use App\Http\Requests\UpdateSettingRequest;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSettingRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Setting $setting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        $setting = Setting::firstOrFail();
        return view('welcome', compact('setting'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSettingRequest $request, Setting $setting)
    {
        $data = $request->validate([
            'app_name' => 'required|string|max:60',
            'short_name' => 'required|string|max:30',
            'start_url' => 'required|string',
            'display' => 'required|in:fullscreen,standalone,minimal-ui,browser',
            'background_color' => 'required|string|max:20',
            'theme_color' => 'required|string|max:20',
            'orientation' => 'required|in:any,portrait,portrait-primary,portrait-secondary,landscape,landscape-primary,landscape-secondary',
            'status_bar' => 'nullable|string|max:20',
            'pwa_version' => 'required|string|max:10',
            'icon_192' => 'nullable|image|mimes:png|max:1024',
            'icon_512' => 'nullable|image|mimes:png|max:2048',
            ]);
            
            
        $setting = Setting::firstOrFail();
        
        
        // Handle icon uploads (store in storage/app/public/icons)
        foreach (['icon_192','icon_512'] as $iconField) {
            if ($request->hasFile($iconField)) {
                // Delete old if exists
                if ($setting->{$iconField}) {
                Storage::disk('public')->delete('icons/'.$setting->{$iconField});
                }
                $path = $request->file($iconField)->store('icons', 'public');
                $data[$iconField] = basename($path);
            } else {
                unset($data[$iconField]);
            }
        }
        
        $setting->update($data);
        return redirect()->back()->with('status', 'PWA settings updated! (Remember to bump version on changes)');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        //
    }
}
