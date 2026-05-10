<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\User\User;
use Illuminate\Http\Request;
use App\Jobs\UserRegistrationJob;
use Illuminate\Http\JsonResponse;
use App\Models\Setup\SetupCounter;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Http\Resources\User\UserResource;
use App\Services\Cache\ClearCacheService;

class UserManagementController extends Controller
{
    // Display a listing of the resource.
    public function index(Request $request)
    {

        $cursor = $request->get('cursor', 'first_page');
        $cacheKey = "user_list_{$cursor}";
        $userData = Cache::tags('user_list')->flexible($cacheKey, [now()->addMonth(), null], function () {
            return User::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name'
            ])
                ->orderBy('last_name', 'asc')
                ->cursorPaginate(30);
        });

        if ($userData->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No staff records found.',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'User records fetched successfully.',
            'data' => UserResource::collection($userData),
            'pagination' => [
                'next_cursor' => $userData->nextCursor()?->encode(),
                'previous_cursor' => $userData->previousCursor()?->encode(),
            ],
        ], 200);
    }

    // Store a newly created resource in storage.
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'titleId' => 'required|int|exists:setup_titles,title_id',
            'firstName'     => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'middleName'    => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'lastName'      => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|int|exists:setup_genders,gender_id',
            'emailAddress' => 'required|string|email|unique:users,email',
            'mobileNumber' => ['required', 'string', 'unique:users,phone_number', 'regex:/^\+?[1-9]\d{1,14}$/',],
            'homeAddress' => 'required|string',
        ]);

        $userId = SetupCounter::generateCustomId('USER');
        $admin = Auth::guard('admin')->user();

        UserRegistrationJob::dispatch($userId, $validated, $admin->staff_id);
        return response()->json(
            [
                'success'  => true,
                'message' => 'User created successfully'
            ],
            201
        );
    }

    // Display the specified resource.
    public function show(string $id)
    {
        $userData = Cache::remember("user_profile_{$id}", now()->addMonth(), function () use ($id) {
            return new UserResource(User::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name'
            ])->findOrFail($id));
        });

        return response()->json([
            'success' => true,
            'message' => 'User profile fetched successfully.',
            'data' => $userData
        ], 200);
    }

    // Update the specified resource in storage.
    public function update(Request $request, string $id)
    {
        $updateUser = User::findOrFail($id);
        if (!$updateUser) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        $request->validate([
            'titleId' => 'required|integer|exists:setup_titles,title_id',
            'firstName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'middleName' => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'lastName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|integer|exists:setup_genders,gender_id',
            'emailAddress' => 'required|string|email|unique:users,email_address,' . $id . ',user_id',
            'mobileNumber' => ['required', 'string', 'unique:users,phone_number,' . $id . ',user_id', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'homeAddress' => 'required|string',
        ]);

        $admin = Auth::guard('admin')->user();
        $updateUser->update([
            'title_id' => $request->titleId,
            'first_name' => strtoupper($request->firstName),
            'middle_name' => strtoupper($request->middleName),
            'last_name' => strtoupper($request->lastName),
            'gender_id' => $request->genderId,
            'email_address' => strtolower($request->emailAddress),
            'phone_number' => $request->mobileNumber,
            'home_address' => strtoupper($request->homeAddress),
            'updated_by' => $admin ? $admin->staff_id : $id,
        ]);

        ClearCacheService::clearListCache('user_list');
        Cache::forget("user_profile_{$id}");

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
        ], 200);
    }
}
