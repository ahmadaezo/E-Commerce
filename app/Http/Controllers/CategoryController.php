<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index()
    {
        return response()->json(Category::all(), 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name|max:255',
            'iamge' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);


        $imagePath = $request->file('iamge')->store('categories', 'public');

        $category = Category::create([
            'name' => $request->name,
            'iamge' => $imagePath,
        ]);

        return response()->json($category, 201);
    }

    public function show($id)
    {
        $category = Category::find($id);
        return $category ? response()->json($category, 200) : response()->json(['message' => 'غير موجود'], 404);
    }

    public function update(Request $request, $id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'غير موجود'], 404);

        $request->validate([
            'name' => 'string|unique:categories,name,' . $id,
            'iamge' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('iamge')) {

            Storage::disk('public')->delete($category->iamge);

            $category->iamge = $request->file('iamge')->store('categories', 'public');
        }

        $category->name = $request->name ?? $category->name;
        $category->save();

        return response()->json($category, 200);
    }

    public function destroy($id)
    {
        $category = Category::find($id);
        if (!$category) return response()->json(['message' => 'غير موجود'], 404);

      
        Storage::disk('public')->delete($category->iamge);
        $category->delete();

        return response()->json(['message' => 'تم الحذف بنجاح'], 200);
    }
}
