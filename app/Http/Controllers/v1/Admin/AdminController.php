<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Admin;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use App\Services\Cache\ClearCacheService;
use App\Http\Resources\Admin\AdminResource;
use App\Jobs\StaffRegistrationJob;

class AdminController extends Controller
{
    // Display a listing of the resource.
    public function index(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        $cursor = $request->get('cursor', 'first_page');
        $cacheKey = "staff_list_{$cursor}";
        $staffData = Cache::tags('staff_list')->flexible($cacheKey, [now()->addMonth(), null], function () use ($admin) {
            return Admin::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name'
            ])
                ->where('staff_id', '!=', $admin->staff_id)
                ->orderBy('last_name', 'asc')
                ->cursorPaginate(30);
        });

        if ($staffData->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'No staff records found.',
                'data' => []
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Staff records fetched successfully.',
            'data' => AdminResource::collection($staffData),
            'pagination' => [
                'next_cursor' => $staffData->nextCursor()?->encode(),
                'previous_cursor' => $staffData->previousCursor()?->encode(),
            ],
        ], 200);
    }

    // Store a newly created resource in storage.
    public function store(Request $request): JsonResponse
    {
        $validated =  $request->validate([
            'titleId' => 'required|int|exists:setup_titles,title_id',
            'firstName'     => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'middleName'    => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'lastName'      => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|int|exists:setup_genders,gender_id',
            'emailAddress' => 'required|string|email|unique:staff,email',
            'mobileNumber' => ['required', 'string', 'unique:staff,phone_number', 'regex:/^\+?[1-9]\d{1,14}$/',],
            'homeAddress' => 'required|string',
            'roleId' => 'required|int|exists:roles,id',
        ]);

     
        $admin = Auth::guard('admin')->user();
       
        StaffRegistrationJob::dispatch($validated, $admin->staff_id);
        
        return response()->json(
            [
                'success'  => true,
                'message' => 'Staff created successfully'
            ],
            201
        );
    }

    // Display the specified resource.
    public function show(string $id)
    {
        $staffData = Cache::remember("staff_profile_{$id}", now()->addMonth(), function () use ($id) {

            return new AdminResource(Admin::with([
                'title:title_id,title_name',
                'gender:gender_id,gender_name',
                'status:status_id,status_name'
            ])->findOrFail($id));
        });

        return response()->json([
            'success' => true,
            'message' => 'Staff profile fetched successfully.',
            'data' => $staffData
        ], 200);
    }

    // Update the specified resource in storage.
    public function update(Request $request, string $id)
    {
        $updateAdmin = Admin::findOrFail($id);
        $request->validate([
            'titleId' => 'required|integer|exists:setup_titles,title_id',
            'firstName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'middleName' => ['nullable', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'lastName' => ['required', 'string', 'regex:/^[A-Za-z\s\'-]+$/', 'min:2', 'max:50'],
            'genderId' => 'required|integer|exists:setup_genders,gender_id',
            'emailAddress' => 'required|string|email|unique:staff,email_address,' . $id . ',staff_id',
            'mobileNumber' => ['required', 'string', 'unique:staff,phone_number,' . $id . ',staff_id', 'regex:/^\+?[1-9]\d{1,14}$/'],
            'homeAddress' => 'required|string',
        ]);

        $admin = Auth::guard('admin')->user();
        $updateAdmin->update([
            'title_id' => $request->titleId,
            'first_name' => strtoupper($request->firstName),
            'middle_name' => strtoupper($request->middleName),
            'last_name' => strtoupper($request->lastName),
            'gender_id' => $request->genderId,
            'email_address' => strtolower($request->emailAddress),
            'phone_number' => $request->mobileNumber,
            'home_address' => strtoupper($request->homeAddress),
            'updated_by' => $admin ? $admin->staff_id : null,
        ]);

        ClearCacheService::clearListCache('staff_list');
        Cache::forget("staff_profile_{$id}");

        return response()->json([
            'success' => true,
            'message' => 'User updated successfully',
        ], 200);
    }
}
