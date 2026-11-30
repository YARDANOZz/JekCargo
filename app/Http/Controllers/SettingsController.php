<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller
{
    public function index()
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $threshold = SystemSetting::get('delay_threshold_hours', 12);
        $groupScenario = SystemSetting::get('group_scenario_name', 'Group A - Southeast Asia to Global');
        $companyName = SystemSetting::get('company_name', 'JekCargo Global Visibility');

        return view('settings.index', compact('threshold', 'groupScenario', 'companyName'));
    }

    public function update(Request $request)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'delay_threshold_hours' => ['required', 'numeric', 'min:1', 'max:168'],
            'group_scenario_name' => ['required', 'string', 'max:255'],
            'company_name' => ['required', 'string', 'max:255'],
        ]);

        $setting1 = SystemSetting::set('delay_threshold_hours', $validated['delay_threshold_hours'], 'Delay threshold alert in hours');
        $setting2 = SystemSetting::set('group_scenario_name', $validated['group_scenario_name'], 'UAS group scenario identifier');
        $setting3 = SystemSetting::set('company_name', $validated['company_name'], 'Display company brand');

        AuditService::log('SETTINGS_UPDATED', $setting1, null, $validated, Auth::user());

        return back()->with('success', 'System parameters updated successfully.');
    }
}
