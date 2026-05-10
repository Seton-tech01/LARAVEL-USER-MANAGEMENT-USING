<?php

namespace App\Http\Controllers\v1\User\Auth;

use App\Models\User\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\User\UserResource;

class UserAuthController extends Controller
{
    // Handle password reset request
    public function resetPassword(Request $request)
    {
        $request->validate([
            'emailAddress' => 'required|email',
        ]);
        $user = User::where('email_address', $request->emailAddress)->first();

        if ($user) {
            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(10); // expires in 10 minutes
            DB::table('reset_password_token')->updateOrInsert(
                ['resetable_id' => $user->user_id],
                [
                    'resetable_type' => User::class,
                    'token' => $otp,
                    'expires_at' => $expiresAt,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            return response()->json([
                'message' => 'Password reset email sent.',
                'expires_at' => $expiresAt,
            ], 200);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'User not found.',

            ], 404);
        }
    }

    // Handle finishing password reset
    public function finishPasswordReset(Request $request)
    {
        $request->validate([
            'userId' => 'required|string',
            'otp' => 'required|integer',
            'newPassword' => 'required|string|min:8|confirmed',
        ]);

        $user = User::where('user_id', $request->userId)->first();

        $resetToken = DB::table('reset_password_token')
            ->where('resetable_id', $user->user_id)
            ->where('token', $request->otp)
            ->first();

        if (!$resetToken) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid OTP'
            ], 400);
        }

        if ($resetToken->expires_at < now()) {
            return response()->json([
                'success' => false,
                'message' => 'OTP has expired'
            ], 400);
        }

        $user->update(['password' => $request->newPassword]);
        DB::table('reset_password_token')->where('resetable_id', $user->user_id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Password reset successfully'
        ]);
    }

    // Handle resending OTP
    public function resendOtp(Request $request)
    {
        $request->validate([
            'userId' => 'required|string',
        ]);

        $user = User::where('user_id', $request->userId)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found.'
            ], 404);
        }

        if ($user) {
            $otp = rand(100000, 999999);
            $expiresAt = now()->addMinutes(10);

            DB::table('reset_password_token')->updateOrInsert(
                ['resetable_id' => $user->user_id],
                [
                    'resetable_type' => User::class,
                    'token' => $otp,
                    'expires_at' => $expiresAt,
                    'created_at' => NOW(),
                    'updated_at' => NOW(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'OTP resent successfully'
            ], 200);
        }
    }

    // Handle user login    
    public function login(Request $request)
    {
        $request->validate([
            'emailAddress' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email_address', $request->emailAddress)->first();



        if ($user && Hash::check($request->password, $user->password)) {

            if ($user->status_id <> 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account suspended! Contact Admin for help.'
                ], 403);
            }

            $expiresAt = now()->addDay(); //10min
            $user->tokens()->delete();
            $token = $user->createToken('auth_token')->plainTextToken;
            $user->tokens()->latest()->first()->update(['expires_at' => $expiresAt]);

            $user->update(['last_login' => now()]);

            return response()->json([
                'success' => true,
                'message' => 'Login successfully',
                'token' => $token,

            ]);
        } else {
            return response()->json([
                'success' => false,
                'message' => 'Invalid email or password'
            ], 401);
        }
    }

    //Handle user logout
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    // Handle change password
    public function changePassword(Request $request)
    {
        $request->validate([
            'currentPassword' => 'required|string',
            'newPassword' => 'required|string|min:8|confirmed',
        ]);

        $user = $request->user();

        if (!Hash::check($request->currentPassword, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Current password is incorrect'
            ], 400);
        }

        $user->update(['password' => $request->newPassword]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully'
        ]);
    }

    // Fetch authenticated user profile
    public function fetchProfile()
    {
        $user = Auth::guard('user')->user();
        $userData = Cache::remember("user_profile_{$user->user_id}", now()->addMonth(), function () use ($user) {
            return new UserResource(User::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name'
            ])->findOrFail($user->user_id));
            return new UserResource($userData);
        });

        return response()->json([
            'success' => true,
            'data' => $userData,
        ], 200);
    }
}
