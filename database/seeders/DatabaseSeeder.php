<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(ContentSeeder::class);
        $this->superAdmin();
    }

    /** Created only when ADMIN_EMAIL and ADMIN_PASSWORD are set: there is no default password. */
    private function superAdmin(): void
    {
        $email = config('site.admin.email');
        $password = config('site.admin.password');

        if (! $email || ! $password) {
            $this->command?->warn('No super admin created. Run: php artisan app:make-admin');

            return;
        }

        $user = User::firstOrNew(['email' => strtolower($email)]);
        if (! $user->exists) {
            $user->name = config('site.admin.name');
            $user->password = $password;
            $user->role = 'super_admin';
            $user->status = 'approved';
            $user->email_verified_at = now();
            $user->approved_at = now();
            $user->save();
        }
    }
}
