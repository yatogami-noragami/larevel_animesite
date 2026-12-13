<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

class DemoMask
{
    public static function isDemo(): bool
    {
        $user = Auth::user();

        return $user && in_array($user->email, ['demo@yokouso.cv', 'demo-admin@yokouso.cv'], true);
    }

    public static function email(?string $email): ?string
    {
        if (! self::isDemo() || ! $email || ! str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);

        return mb_substr($local, 0, 1) . '***@' . $domain;
    }

    // Mask any email addresses typed inside free text (contact messages, comments).
    public static function text(?string $text): ?string
    {
        if (! self::isDemo() || ! $text) {
            return $text;
        }

        return preg_replace_callback(
            '/[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,}/',
            fn ($m) => self::email($m[0]),
            $text
        );
    }
}
