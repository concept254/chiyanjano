<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Notifications\SiteMessage;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnquiryController extends Controller
{
    public function contact()
    {
        return view('site.contact', [
            'meta' => \App\Models\Page::header('contact'),
            'branches' => \App\Models\Branch::published()->ordered()->get()->groupBy('country'),
        ]);
    }

    public function send(Request $request)
    {
        $done = 'Thank you. Your message has been received.';
        if ($request->filled('website')) { // honeypot
            return back()->with('status', $done);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:40',
            'subject' => 'required|string|max:190',
            'message' => 'required|string|max:4000',
        ]);
        $message = ContactMessage::create($data);
        Notify::staff('New website message', 'A new contact message is waiting in the dashboard.', route('admin.messages.show', $message));

        return back()->with('status', $done);
    }

    public function subscribe(Request $request)
    {
        $done = 'Almost there. If this address is new to our list, we have emailed you a confirmation link.';
        if (! $request->filled('website')) {
            $data = $request->validate(['email' => 'required|email|max:190', 'name' => 'nullable|string|max:120']);
            $subscriber = Subscriber::firstOrCreate(
                ['email' => strtolower($data['email'])],
                ['name' => $data['name'] ?? null, 'token' => Str::random(48)],
            );
            if (! $subscriber->confirmed_at || $subscriber->unsubscribed_at) {
                Notify::send($subscriber, new SiteMessage(
                    'Please confirm your subscription',
                    ['Confirm that you would like to receive updates from Chiyanjano.', 'If you did not ask for this, you can ignore this email.'],
                    'Confirm subscription',
                    route('subscribe.confirm', $subscriber->token),
                ));
            }
        }

        return $request->expectsJson() ? response()->json(['message' => $done]) : back()->with('status', $done);
    }

    public function confirm(string $token)
    {
        $subscriber = Subscriber::where('token', $token)->firstOrFail();
        $subscriber->update(['confirmed_at' => now(), 'unsubscribed_at' => null]);

        return view('site.message', [
            'title' => 'Subscription confirmed',
            'text' => 'You will now receive updates from Chiyanjano.',
            'link' => route('unsubscribe', $token),
            'linkLabel' => 'Unsubscribe',
        ]);
    }

    public function unsubscribeForm(string $token)
    {
        Subscriber::where('token', $token)->firstOrFail();

        return view('site.unsubscribe', ['token' => $token]);
    }

    public function unsubscribe(string $token)
    {
        Subscriber::where('token', $token)->firstOrFail()->update(['unsubscribed_at' => now()]);

        return view('site.message', ['title' => 'You have unsubscribed', 'text' => 'You will not receive further updates.']);
    }
}
