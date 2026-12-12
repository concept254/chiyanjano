<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class MakeAdmin extends Command
{
    protected $signature = 'app:make-admin';

    protected $description = 'Create or promote a super administrator';

    public function handle(): int
    {
        $email = strtolower((string) $this->ask('Email address'));
        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('That is not a valid email address.');

            return self::FAILURE;
        }

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->name = (string) $this->ask('Full name');
            $password = (string) $this->secret('Password (at least 10 characters)');
            if (mb_strlen($password) < 10) {
                $this->error('Password is too short.');

                return self::FAILURE;
            }
            $user->password = $password;
        }
        $user->role = 'super_admin';
        $user->status = 'approved';
        $user->email_verified_at ??= now();
        $user->approved_at ??= now();
        $user->save();

        $this->info("{$email} is now a super administrator.");

        return self::SUCCESS;
    }
}
