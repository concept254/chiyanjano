<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Service;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class AccountController extends Controller
{
    public function index(Request $request)
    {
        return view('account.index', [
            'user' => $request->user(),
            'services' => Service::published()->ordered()->get(),
            'requests' => $request->user()->serviceRequests()->with('service')->latest('id')->get(),
        ]);
    }

    public function request(Request $request)
    {
        $data = $request->validate([
            'service_id' => 'required|exists:services,id',
            'preferred_contact' => 'required|in:email,phone,whatsapp',
            'message' => 'nullable|string|max:2000',
        ]);
        $item = $request->user()->serviceRequests()->create($data);
        ActivityLog::record('request_created', "Request #{$item->id} for {$item->service->title}", $item);
        Notify::staff('New service request', 'A new service request is waiting in the dashboard.', route('admin.requests.show', $item));

        return back()->with('status', 'Your request has been sent. We will be in touch.');
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:40',
            'organisation' => 'nullable|string|max:190',
            'current_password' => 'nullable|required_with:password|current_password',
            'password' => ['nullable', 'confirmed', Password::min(10)],
        ]);
        $user = $request->user();
        $user->fill(collect($data)->only('name', 'phone', 'organisation')->all());
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }
        $user->save();

        return back()->with('status', 'Your details have been saved.');
    }
}
