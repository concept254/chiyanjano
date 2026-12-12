<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\ServiceRequest;
use App\Models\Subscriber;
use App\Models\User;
use App\Support\Csv;

class ExportController extends Controller
{
    public function __invoke(string $type)
    {
        [$headings, $query, $row] = match ($type) {
            'users' => [
                ['ID', 'Name', 'Email', 'Phone', 'Organisation', 'Interest', 'Role', 'Status', 'Registered', 'Approved'],
                User::query(),
                fn (User $u) => [$u->id, $u->name, $u->email, $u->phone, $u->organisation, $u->interest, $u->role, $u->status, $u->created_at, $u->approved_at],
            ],
            'subscribers' => [
                ['ID', 'Email', 'Name', 'Status', 'Subscribed', 'Confirmed'],
                Subscriber::query(),
                fn (Subscriber $s) => [$s->id, $s->email, $s->name, $s->status, $s->created_at, $s->confirmed_at],
            ],
            'requests' => [
                ['ID', 'Name', 'Email', 'Service', 'Contact by', 'Status', 'Message', 'Created'],
                ServiceRequest::with('user', 'service'),
                fn (ServiceRequest $r) => [$r->id, $r->user?->name, $r->user?->email, $r->service?->title, $r->preferred_contact, $r->status, $r->message, $r->created_at],
            ],
            'messages' => [
                ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Received'],
                ContactMessage::query(),
                fn (ContactMessage $m) => [$m->id, $m->name, $m->email, $m->phone, $m->subject, $m->message, $m->created_at],
            ],
            'logs' => [
                ['ID', 'When', 'User', 'Action', 'Description', 'IP address'],
                ActivityLog::with('user'),
                fn (ActivityLog $l) => [$l->id, $l->created_at, $l->user?->email, $l->action, $l->description, $l->ip_address],
            ],
            default => abort(404),
        };

        abort_if($type === 'logs' && ! auth()->user()->isSuperAdmin(), 403);
        ActivityLog::record('export', "Exported {$type} to CSV");

        return Csv::download($type, $headings, $query->lazyById(200)->map($row));
    }
}
