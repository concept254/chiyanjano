<?php

namespace App\Support;

use App\Models\User;
use App\Notifications\SiteMessage;
use Illuminate\Notifications\Notification;
use Throwable;

class Notify
{
    /** A mail server problem is logged and never breaks the page. */
    public static function send(object $notifiable, Notification $notification): bool
    {
        try {
            $notifiable->notify($notification);

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    public static function staff(string $subject, string $line, string $url): void
    {
        User::whereIn('role', ['admin', 'super_admin'])->where('status', 'approved')->get()
            ->each(fn (User $user) => static::send($user, new SiteMessage($subject, [$line], 'Open the dashboard', $url)));
    }
}
