<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\ServiceRequest;
use App\Models\Subscriber;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        return view('admin.dashboard', [
            'stats' => [
                ['Sign-ups to approve', User::where('status', 'pending_approval')->count(), 'user-check', route('admin.signups')],
                ['Open requests', ServiceRequest::whereIn('status', ['new', 'in_review'])->count(), 'clipboard-list', route('admin.requests.index')],
                ['Unread messages', ContactMessage::whereNull('read_at')->count(), 'mail', route('admin.messages.index')],
                ['Subscribers', Subscriber::whereNotNull('confirmed_at')->whereNull('unsubscribed_at')->count(), 'bell-ring', route('admin.subscribers.index')],
                ['Members', User::where('status', 'approved')->where('role', 'member')->count(), 'users', route('admin.users.index')],
            ],
            'pending' => User::where('status', 'pending_approval')->latest('id')->take(5)->get(),
            'requests' => ServiceRequest::with('user', 'service')->latest('id')->take(5)->get(),
            'logs' => auth()->user()->isSuperAdmin() ? ActivityLog::with('user')->latest('id')->take(8)->get() : collect(),
        ]);
    }
}
