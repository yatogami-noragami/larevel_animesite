<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DemoReadOnlyMiddleware
{
    /**
     * Public read-only demo accounts: demo@yokouso.cv (user view)
     * and demo-admin@yokouso.cv (admin view)
     *
     * The demo user may browse every page its role can see, but any
     * request that would change data is blocked. Login/logout are
     * always allowed so visitors can get in and out.
     */
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->email, ['demo@yokouso.cv', 'demo-admin@yokouso.cv'], true)) {
            return $next($request);
        }

        $path = trim($request->path(), '/');

        // Always allow signing in / out.
        if (preg_match('#(^|/)(login|logout|loginPage)(/|$)#', $path)) {
            return $next($request);
        }

        $isReadOnlyMethod = in_array($request->method(), ['GET', 'HEAD', 'OPTIONS'], true);

        // Some legacy routes mutate data over GET (e.g. .../delete/{id}).
        $isMutatingGet = $isReadOnlyMethod
            && preg_match('#(delete|remove|reject|fullfill|fulfill|promote|downgrade)#i', $path);

        if ($isReadOnlyMethod && ! $isMutatingGet) {
            return $next($request);
        }

        $message = 'Read-only demo account: changes are disabled. Please look around freely!';

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json(['message' => $message], 403);
        }

        return redirect()->back(302, [], '/')
            ->with('error', $message)
            ->withErrors(['demo' => $message]);
    }
}
