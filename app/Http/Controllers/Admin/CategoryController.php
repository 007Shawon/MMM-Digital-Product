<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use Toastr;
use Image;
use File;
use Str;
class CategoryController extends Controller
{
    function __construct()
    {
         $this->middleware('permission:category-list|category-create|category-edit|category-delete', ['only' => ['index','store']]);
         $this->middleware('permission:category-create', ['only' => ['create','store']]);
         $this->middleware('permission:category-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:category-delete', ['only' => ['destroy']]);
    }

    public function index(Request $request)
    {
        $data = Category::orderBy('id','DESC')->with('category')->get();
        // return $data;
        return view('backEnd.category.index',compact('data'));
    }
    public function create()
    {
        $categories = Category::orderBy('id','DESC')->select('id','name')->get();
        return view('backEnd.category.create',compact('categories'));
    }
 
public function store(Request $request)
{
    $request->validate([
        'name'   => 'required',
        'status' => 'required',
    ]);

    $input = $request->except(['image']);

    // Image upload
    if ($request->hasFile('image')) {

        $image = $request->file('image');

        // Ensure directory exists
        $uploadPath = public_path('uploads/category/');
        if (!File::exists($uploadPath)) {
            File::makeDirectory($uploadPath, 0755, true);
        }

        // Clean filename
        $filename = time() . '-' . pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
        $filename = strtolower(preg_replace('/\s+/', '-', $filename)) . '.webp';

        $fullPath = $uploadPath . $filename;

        // Process image (define width to avoid error)
        $img = Image::make($image->getRealPath())
            ->encode('webp', 90)
            ->resize(300, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

        $img->save($fullPath);

        // Save relative path
        $input['image'] = 'uploads/category/' . $filename;
    } else {
        $input['image'] = null;
    }

    // Slug
    $input['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name), '-'));

    // Other fields
    $input['parent_id'] = $request->parent_id ?? 0;
    $input['front_view'] = $request->has('front_view') ? 1 : 0;
    $input['status'] = $request->status ? 1 : 0;

    Category::create($input);

    Toastr::success('Success', 'Data inserted successfully');
    return redirect()->route('categories.index');
}

    
    public function edit($id)
    {
        $edit_data = Category::find($id);
        $categories = Category::select('id','name')->get();
        return view('backEnd.category.edit',compact('edit_data','categories'));
    }
    

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);

        $category = Category::findOrFail($request->id);
        $input = $request->except(['image']);

        if ($request->hasFile('image')) {

            $image = $request->file('image');

            $uploadPath = public_path('uploads/category/');
            if (!File::exists($uploadPath)) {
                File::makeDirectory($uploadPath, 0755, true);
            }

            $filename = time() . '-' . pathinfo($image->getClientOriginalName(), PATHINFO_FILENAME);
            $filename = strtolower(preg_replace('/\s+/', '-', $filename)) . '.webp';

            $fullPath = $uploadPath . $filename;

            $img = Image::make($image->getRealPath())
                ->encode('webp', 90)
                ->resize(300, null, function ($constraint) {
                    $constraint->aspectRatio();
                    $constraint->upsize();
                });

            $img->save($fullPath);

            if ($category->image && File::exists(public_path($category->image))) {
                File::delete(public_path($category->image));
            }

            $input['image'] = 'uploads/category/' . $filename;
        }


        // Slug
        $input['slug'] = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $request->name), '-'));

        // Other fields
        $input['parent_id'] = $request->parent_id ?? 0;
        $input['front_view'] = $request->has('front_view') ? 1 : 0;
        $input['status'] = $request->has('status') ? 1 : 0;

        $category->update($input);

        Toastr::success('Success', 'Data updated successfully');
        return redirect()->route('categories.index');
    }

 
    public function inactive(Request $request)
    {
        $inactive = Category::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Category::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Category::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
}
