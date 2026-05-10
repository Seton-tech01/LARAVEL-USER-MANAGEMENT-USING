<?php

namespace App\Http\Controllers\v1\Admin;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;

class RoleController extends Controller
{
    // Display a listing of the resource.
public function index()
{
    $fetchAllRole = Role::all(); // ← parentheses

    if ($fetchAllRole->isEmpty()) {
        return response()->json([
            'success' => false,
            'message' => 'No record found'
        ], 404);
    }

    return response()->json([
        'success' => true,
        'data' => $fetchAllRole,
        'message' => 'Role records fetched successfully'
    ], 200);
}


    // Store a newly created resource in storage.
    public function store(Request $request)
    {
        $request->validate([
            'roleName' => 'required|string|unique:roles,name',
            'permissions' => 'required|array',
            'permissions.*' => 'integer|exists:permissions,id',
        
        ]);
        Role::create([
            'name' => ucwords($request->roleName),
            'guard_name' => 'admin',
        ])->syncPermissions($request->permissions);

        return response()->json([
            'success' => true,
            'message' => 'Role created successfully'
        ]); 
    }



    // Update the specified resource in storage.
  public function update(Request $request, string $id)
{
    $role = Role::findOrFail($id);
    $validated = $request->validate([
        'roleName' => 'required|string|unique:roles,name,' . $id,
        'permissions' => 'required|array',
        'permissions.*' => 'integer|exists:permissions,id',
    ]);
    $role->update([
        'name' => ucwords($validated['roleName']),
        'guard_name' => 'admin',
    ]);
    $role->syncPermissions($validated['permissions']);
    return response()->json([
        'success' => true,
        'message' => 'Role updated successfully',
    ], 200);
}

}
