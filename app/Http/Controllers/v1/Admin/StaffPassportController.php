<?php

namespace App\Http\Controllers\v1\Admin;

use App\Models\Admin\Admin;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class StaffPassportController extends Controller
{

    public function update(Request $request, string $id)
    {
        $request->validate([
            'passport' => 'required|image|dimensions:min_width=200,min_height=200|max:2048',
        ]);

        try {
            $admin = Admin::findOrFail($id);
            if (
                $admin->profile_pix &&
                $admin->profile_pix !== Admin::DEFAULT_PASSPORT &&
                Storage::disk('public')->exists("passports/staffPictures/{$admin->profile_pix}")
            ) {
                Storage::disk('public')->delete("passports/staffPictures/{$admin->profile_pix}");
            }

            $file = $request->file('passport');
            $fileName = $admin->staff_id . Str::uuid() . '.' . $file->extension();

            $file->storeAs('passports/staffPictures', $fileName, 'public');

            $admin->passport = $fileName;
            $admin->save();

            return response()->json([
                'success' => true,
                'message' => 'Passport updated successfully',
                'passportUrl' => Storage::url('passports/staffPictures/' . $fileName),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update passport',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
