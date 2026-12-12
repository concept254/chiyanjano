<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SystemController extends Controller
{
    public function settings()
    {
        return view('admin.settings', ['groups' => config('admin.settings'), 'values' => Setting::map()]);
    }

    public function saveSettings(Request $request)
    {
        $rules = [];
        foreach (config('admin.settings') as $fields) {
            foreach ($fields as $key => $field) {
                $rules[$key] = $field['rules'];
            }
        }
        foreach ($request->validate($rules) as $key => $value) {
            Setting::put($key, $value);
        }
        ActivityLog::record('settings_saved', 'Website settings updated');

        return back()->with('status', 'Settings saved.');
    }

    public function logs(Request $request)
    {
        $action = $request->query('action');

        return view('admin.logs', [
            'logs' => ActivityLog::with('user')->when($action, fn ($q) => $q->where('action', $action))->latest('id')->paginate(40)->withQueryString(),
            'actions' => ActivityLog::query()->distinct()->orderBy('action')->pluck('action'),
            'action' => $action,
        ]);
    }
}
