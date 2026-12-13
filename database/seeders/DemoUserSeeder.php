<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Create/update the public read-only demo account.
     *
     * Credentials (intended to be public, e.g. on the portfolio):
     *   email:    demo@yokouso.cv
     *   password: demo1234
     *
     * demo@yokouso.cv (role "user"): user homepage, anime/movie lists,
     * details, comments and bookmarks.
     * demo-admin@yokouso.cv / demo1234 (role "admin"): also sees the
     * admin dashboard, user list, requests and content management pages.
     * DemoReadOnlyMiddleware blocks every data-changing request for both.
     *
     * Safe to run repeatedly:
     *   php artisan db:seed --class=DemoUserSeeder
     */
    public function run()
    {
        $demo = User::updateOrCreate(
            ['email' => 'demo@yokouso.cv'],
            [
                'name' => 'Demo User',
                'role' => 'user',
                'password' => Hash::make('demo1234'),
            ]
        );

        // email_verified_at is not mass-assignable; set it directly so
        // "verified" middleware never blocks the demo account.
        if (! $demo->email_verified_at) {
            $demo->forceFill(['email_verified_at' => now()])->save();
        }

        $demoAdmin = User::updateOrCreate(
            ['email' => 'demo-admin@yokouso.cv'],
            [
                'name' => 'Demo Admin',
                'role' => 'admin',
                'password' => Hash::make('demo1234'),
            ]
        );

        if (! $demoAdmin->email_verified_at) {
            $demoAdmin->forceFill(['email_verified_at' => now()])->save();
        }
    }
}
