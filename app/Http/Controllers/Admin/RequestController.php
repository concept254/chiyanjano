<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ServiceRequest;
use App\Notifications\SiteMessage;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        return view('admin.requests.index', [
            'items' => ServiceRequest::with('user', 'service')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest('id')->paginate(20)->withQueryString(),
            'status' => $status,
        ]);
    }

    public function show(ServiceRequest $serviceRequest)
    {
        return view('admin.requests.show', ['item' => $serviceRequest->load('user', 'service', 'logs.user')]);
    }

    public function update(Request $request, ServiceRequest $serviceRequest)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(ServiceRequest::STATUSES))],
            'admin_notes' => 'nullable|string|max:4000',
        ]);
        $changed = $serviceRequest->status !== $data['status'];
        $serviceRequest->update($data);
        $label = ServiceRequest::STATUSES[$data['status']];
        ActivityLog::record('request_updated', "Request #{$serviceRequest->id}: ".($changed ? "status set to {$label}" : 'notes updated'), $serviceRequest);

        if ($changed) {
            Notify::send($serviceRequest->user, new SiteMessage('Your request has been updated', ["The status of your request is now: {$label}."], 'View my account', route('account')));
        }

        return back()->with('status', 'Request saved.');
    }
}
