<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\User;
use Dotenv\Exception\ValidationException;
use Illuminate\Contracts\Cache\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //
    public function register(StoreUserRequest $request): string
{


    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password),
    ]);

    return $user->createToken($request->device_name)->plainTextToken;
}

public function login(LoginRequest $request): string
{

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
       throw ValidationException::withMessages([
           'email' => ['The provided credentials are incorrect.'],
       ]);
    } else {
    return $user->createToken($request->device_name)->plainTextToken;
    }
}

public function logout(Request $request)
{
   $user=User::where('email', $request->email)->first();
   if($user){
    $user->tokens()->delete();
   }
   return response()->noContent();

}


}
