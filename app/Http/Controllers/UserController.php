<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserLoginRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserController extends Controller
{
    public function login(UserLoginRequest $request): JsonResponse
    {
        $data = $request->validated();

        $portal = Http::asForm()->post('https://portal.polmed.ac.id/', [
            'LoginForm' => [
                'username' => $data['username'],
                'password' => $data['password'],
            ]
        ]);

        $status = str_contains((string)$portal->effectiveUri(), 'r=');
        
        $user = User::where('nim', $data['username']);

        if ($user->count() == 0 || !$status) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => ["username or password is incorrect"]
                ]
            ], 404));
        }

        $user = $user->first();

        $user->token = Str::uuid()->toString();
        $user->save();

        return (new UserResource($user))->response()->setStatusCode(200);
    }
}
