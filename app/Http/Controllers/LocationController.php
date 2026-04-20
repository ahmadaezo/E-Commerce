<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
    // عرض كل العناوين الخاصة بالمستخدم
    public function index(Request $request)
    {
        $locations = $request->user()->locations;

        return response()->json([
            'status' => true,
            'data' => $locations
        ]);
    }

    // إضافة عنوان جديد
    public function store(Request $request)
    {
        $request->validate([
            'street'   => 'required|string|max:255',
            'building' => 'required|string|max:255',
            'area'     => 'required|string|max:255'
        ]);

        $location = $request->user()->locations()->create([
            'street'   => $request->street,
            'building' => $request->building,
            'area'     => $request->area,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Location added successfully',
            'data' => $location
        ], 201);
    }

    // تحديث عنوان
    public function update(Request $request, $id)
    {
        $request->validate([
            'street'   => 'required|string|max:255',
            'building' => 'required|string|max:255',
            'area'     => 'required|string|max:255'
        ]);

        $location = $request->user()->locations()->find($id);

        if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Location not found'
            ], 404);
        }

        $location->update($request->only(['street', 'building', 'area']));

        return response()->json([
            'status' => true,
            'message' => 'Location updated successfully',
            'data' => $location
        ]);
    }

    // حذف عنوان
    public function destroy(Request $request, $id)
    {
        $location = $request->user()->locations()->find($id);

        if (!$location) {
            return response()->json([
                'status' => false,
                'message' => 'Location not found or unauthorized'
            ], 404);
        }

        $location->delete();

        return response()->json([
            'status' => true,
            'message' => 'Location deleted successfully'
        ]);
    }
}
