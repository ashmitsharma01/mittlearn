<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public $data = [];

    public function index()
    {
        $this->data['categories'] = Category::getCategories();
        // return $this->data;
        return view('admin.categories.index', $this->data);
    }
    public function addShow()
    {
        $this->data['data'] = Category::where('parent_id', null)->where('is_default', 1)->with('children')->pluck('name', 'id');
        return view('admin.categories.add', $this->data);
    }
    public function save(Request $request)
    {
        $sanitizedData = $request->all();
        $validator = Validator::make($sanitizedData, [
            'name' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'icon' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'status' => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $subCategory = new Category;
        $subCategory->name = $request->name;
        $subCategory->description = $request->description;

        if ($request->hasFile('featured_image')) {
            $filename = time() . '.' . $request->file('featured_image')->getClientOriginalExtension();
            $path = 'uploads/categories/featuredImage/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($request->file('featured_image')));
            $subCategory->featured_image = $filename;
        }

        if ($request->hasFile('icon')) {
            $filename = time() .  '.' . $request->file('icon')->getClientOriginalExtension();
            $path = 'uploads/categories/icon/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($request->file('icon')));
            $subCategory->icon = $filename;
        }

        $subCategory->status = $request->status;
        $subCategory->parent_id = null;
        $subCategory->is_default = 1;

        if ($subCategory->save()) {
            return redirect()->route('category.index')->with('success', 'Your Data has been saved');
        } else {
            return redirect()->route('sub-category.add')->with('error', 'Something went wrong.');
        }
    }

    public function edit($id)
    {
        $subCategory = Category::findOrFail($id);
        $this->data['subCategory'] = $subCategory;
        $this->data['categoryHierarchy'] = $subCategory->parent_id ? $this->getCategoryHierarchy($subCategory->parent_id) : '';
        return view('admin.categories.edit', $this->data);
    }

    public function getCategoryHierarchy($categoryId)
    {
        $category = Category::find($categoryId);
        if (!$category) {
            return '';
        }
        $hierarchy = [];
        $hierarchy[] = $category->name;
        while ($category->parent_id) {
            $category = Category::find($category->parent_id);
            if ($category) {
                array_unshift($hierarchy, $category->name);
            } else {
                break;
            }
        }
        return implode(' / ', $hierarchy);
    }
    public function update(Request $request, $id)
    {
        $subCategory = Category::where('id', $request->id)->first();

        $slug = generateUniqueSlug($request->name, Category::class, 'slug', $request->id);

        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'featured_image' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'icon' => 'nullable|image|mimes:jpeg,jpg,png,gif|max:2048',
            'status' => 'required',
        ]);
        $subCategory->name = $request->name;
        $subCategory->slug = $slug;
        $subCategory->status = $request->status;
        $subCategory->description = $request->description;

        if ($request->hasFile('featured_image')) {
            $filename = time() . '.' . $request->file('featured_image')->getClientOriginalExtension();
            $path = 'uploads/categories/featuredImage/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($request->file('featured_image')));
            $subCategory->featured_image = $filename;
        }
        if ($request->hasFile('icon')) {
            $filename = time() .  '.' . $request->file('icon')->getClientOriginalExtension();
            $path = 'uploads/categories/icon/' . $filename;
            Storage::disk('public')->put($path, file_get_contents($request->file('icon')));
            $subCategory->icon = $filename;
        }
        $subCategory->save();
        return redirect()->route('category.index')->with('success', 'Subcategory updated successfully');
    }
    public function destroy($id)
    {
        $subcategory = Category::with('subcategories')->findOrFail($id);
        $this->deleteSubcategoryRecursively($subcategory);
        return back()->with('success', 'Subcategory and related subcategories deleted successfully');
    }

    private function deleteSubcategoryRecursively($category)
    {
        foreach ($category->subcategories as $sub) {
            $this->deleteSubcategoryRecursively($sub);
        }
        $category->delete();
    }
}
