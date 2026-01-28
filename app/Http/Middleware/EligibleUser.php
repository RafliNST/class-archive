<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class EligibleUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!isset(User::ELIGIBLE[$request->input('username')])) {
            return response()->json([
                'errors' => [
                    'message' => ['forbidden access']
                ]
            ], 403);

        }

        $user_exist = User::where('nim', $request->input('username'));

        if ($user_exist->count() == 0) {
            User::create([
                'nim' => $request->input('username'),
                'full_name' => Arr::get(User::ELIGIBLE, $request->input('username')),
            ]);
        }

        return $next($request);
    }
}
