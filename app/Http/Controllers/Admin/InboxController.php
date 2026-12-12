<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactMessage;
use App\Models\Subscriber;

class InboxController extends Controller
{
    public function messages()
    {
        return view('admin.messages.index', ['items' => ContactMessage::latest('id')->paginate(20)]);
    }

    public function message(ContactMessage $message)
    {
        if (! $message->read_at) {
            $message->update(['read_at' => now()]);
        }

        return view('admin.messages.show', ['item' => $message]);
    }

    public function destroyMessage(ContactMessage $message)
    {
        ActivityLog::record('message_deleted', "Deleted message #{$message->id}", $message);
        $message->delete();

        return redirect()->route('admin.messages.index')->with('status', 'Message deleted.');
    }

    public function subscribers()
    {
        return view('admin.subscribers', ['items' => Subscriber::latest('id')->paginate(30)]);
    }

    public function destroySubscriber(Subscriber $subscriber)
    {
        ActivityLog::record('subscriber_deleted', "Removed subscriber {$subscriber->email}", $subscriber);
        $subscriber->delete();

        return back()->with('status', 'Subscriber removed.');
    }
}
