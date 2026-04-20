<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{

    public function index()
    {
        $brands = Brand::all();
        return response()->json($brands, 200);
    }


    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:brands,name|max:255',
        ]);

        $brand = Brand::create([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'تمت إضافة الماركة بنجاح',
            'brand' => $brand
        ], 201);
    }


    public function show($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'الماركة غير موجودة'], 404);
        }

        return response()->json($brand, 200);
    }


    public function update(Request $request, $id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'الماركة غير موجودة'], 404);
        }

        $request->validate([
            'name' => 'required|string|unique:brands,name,' . $id . '|max:255',
        ]);

        $brand->update([
            'name' => $request->name
        ]);

        return response()->json([
            'message' => 'تم تحديث الماركة بنجاح',
            'brand' => $brand
        ], 200);
    }

   
    public function destroy($id)
    {
        $brand = Brand::find($id);

        if (!$brand) {
            return response()->json(['message' => 'الماركة غير موجودة'], 404);
        }

        $brand->delete();

        return response()->json(['message' => 'تم حذف الماركة بنجاح'], 200);
    }
}
