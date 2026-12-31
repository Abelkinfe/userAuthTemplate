<?php

namespace App\Http\Controllers\AUTH;

use App\Http\Controllers\Controller;
use App\Http\Requests\userAuthentication\forgetPasswordRequest;
use App\Http\Requests\userAuthentication\loginRequest;
use App\Http\Requests\userAuthentication\LogoutRequest;
use App\Http\Requests\userAuthentication\RegisterRequest;
use App\Http\Requests\userAuthentication\ResetPasswordRequest;
use App\Http\Resources\userAuthentication\userResource;
use App\Models\User;
use Illuminate\Database\Eloquent\Attributes\UseResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Http\Request;

class userAuthenticationController extends Controller
{

//     public function me(Request $request): UserResource
// {
//     return new UserResource($request->user());
// }

    
    public function Register(RegisterRequest $request)
    {
        $user = User::create($request->validated());

        return response()->json([
            'user' => new UseResource($user),
            'token' => $user->createToken('auth_token')->plainTextToken
        ], 201);
    }

    public function Login(loginRequest $request)
    {
        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {

            return response()->json(['message' => 'wrong email and password'], 401);
        }

        return response()->json([
            'user' => new userResource($user),
            'token' => $user->createToken('auth_token')->plainTextToken
        ], 201);
    }

    public function Logout(LogoutRequest $request)
    {
        $request->createAccessToken()->delete();

        return response()->json(['message' => 'successfully logged out']);

    }

    public function ForgetPassword(forgetPasswordRequest $request)
    {
        $status = Password::RESET_LINK_SENT($request->email);

        return response()->json(['message' => 'your token has been sent to your email'], 201);
    }

    public function ResetPassword(ResetPasswordRequest $request)
    {
        $status = Password::reset(
            $request->validated(),
            fn(User $user, sting $password) => $user->update(['password', $password])
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json(['message' => __($status)], 422);
        }
        $user = User::where('email', $request->email)->first();
        return response()->json([
            'user' => new userResource($user),
            'token' => $user->createToken()->plainTextToken
        ], 422);
    }


}
