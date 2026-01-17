<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Productimage;
use App\Models\Productprice;
use App\Models\Productcolor;
use App\Models\Productsize;
use App\Models\Category;
use App\Models\Subcategory;
use App\Models\Childcategory;
use App\Models\Brand;
use App\Models\Color;
use App\Models\Size;
use Toastr;
use File;
use Str;
use Image;
use DB;

class ProductController extends Controller
{
    public function getSubcategory(Request $request)
    {
        $subcategory = DB::table("subcategories")
        ->where("category_id", $request->category_id)
        ->pluck('subcategoryName', 'id');
        return response()->json($subcategory);
    }
    public function getChildcategory(Request $request)
    {
        $childcategory = DB::table("childcategories")
        ->where("subcategory_id", $request->subcategory_id)
        ->pluck('childcategoryName', 'id');
        return response()->json($childcategory);
    }
    
    
    function __construct()
    {
         $this->middleware('permission:product-list|product-create|product-edit|product-delete', ['only' => ['index','show']]);
         $this->middleware('permission:product-create', ['only' => ['create','store']]);
         $this->middleware('permission:product-edit', ['only' => ['edit','update']]);
         $this->middleware('permission:product-delete', ['only' => ['destroy']]);
    }
    
    
    public function index(Request $request)
    {
        if($request->keyword){
            $data = Product::orderBy('id','DESC')->where('name', 'LIKE', '%' . $request->keyword . "%")->with('image','category')->paginate(50);
        }else{
            $data = Product::orderBy('id','DESC')->with('image','category')->paginate(50);
        }
        return view('backEnd.product.index',compact('data'));
    }
    public function create()
    {
        $categories = Category::where('parent_id','=','0')->where('status',1)->select('id','name','status')->with('childrenCategories')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $colors = Color::where('status','1')->get();
        $sizes = Size::where('status','1')->get();
        return view('backEnd.product.create',compact('categories','brands','colors','sizes'));
    }
    public function store(Request $request)
    {
        // 1. Validate request
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'new_price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'old_price' => 'nullable|numeric',
            'description' => 'required|string',
            'product_info' => 'required|string',
            'note' => 'nullable|string',
            'sold' => 'nullable|integer',
            'image.*' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'proSize' => 'nullable|array',
            'proColor' => 'nullable|array',
        ]);

        // 2. Generate slug and product code
        $last_id = Product::orderBy('id', 'desc')->value('id') ?? 0;
        $new_id = $last_id + 1;

        $input = $request->except(['image','files','proSize','proColor']);

        $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$new_id));
        $input['pro_video'] = $this->getYouTubeVideoId($request->pro_video ?? '');
        $input['status'] = $request->status ? 1 : 0;
        $input['topsale'] = $request->topsale ? 1 : 0;
        $input['flashsale'] = $request->flashsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0; // if you have this field
        $input['product_code'] = 'P' . str_pad($new_id, 4, '0', STR_PAD_LEFT);

        // 3. Create product
        $product = Product::create($input);

        // 4. Attach sizes and colors if present
        if($request->has('proSize')) {
            $product->sizes()->attach($request->proSize);
        }
        if($request->has('proColor')) {
            $product->colors()->attach($request->proColor);
        }

        // 5. Upload images
        if($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));
                $uploadPath = 'public/uploads/product/';
                $image->move($uploadPath, $name);

                Productimage::create([
                    'product_id' => $product->id,
                    'image' => $uploadPath.$name,
                ]);
            }
        }

        // 6. Success message & redirect
        Toastr::success('Success', 'Product created successfully');
        return redirect()->route('products.index');
    }

    
    public function edit($id)
    {
        $edit_data = Product::with('images')->find($id);
        $categories = Category::where('parent_id','=','0')->where('status',1)->select('id','name','status')->get();
        $categoryId = Product::find($id)->category_id;
        $subcategoryId = Product::find($id)->subcategory_id;
        $subcategory = Subcategory::where('category_id', '=', $categoryId)->select('id','subcategoryName','status')->get();
        $childcategory = Childcategory::where('subcategory_id', '=', $subcategoryId)->select('id', 'childcategoryName', 'status')->get();
        $brands = Brand::where('status','1')->select('id','name','status')->get();
        $totalsizes = Size::where('status',1)->get();
        $totalcolors = Color::where('status',1)->get();
        $selectcolors = Productcolor::where('product_id',$id)->get();
        $selectsizes = Productsize::where('product_id',$id)->get();
        return view('backEnd.product.edit',compact('edit_data','categories', 'subcategory', 'childcategory', 'brands', 'selectcolors', 'selectsizes','totalsizes', 'totalcolors'));
    }
    public function price_edit()
    {
        $products = DB::table('products')->select('id','name','status','old_price','new_price','stock')->where('status',1)->get();;
        return view('backEnd.product.price_edit',compact('products'));
    }

    // Price bulk update
    public function price_update(Request $request)
    {
        $ids = $request->ids;
        foreach ($ids as $key => $id) {
            $product = Product::find($id);
            if ($product) {
                $product->update([
                    'old_price' => $request->old_price[$key] ?? $product->old_price,
                    'new_price' => $request->new_price[$key] ?? $product->new_price,
                    'stock' => $request->stock[$key] ?? $product->stock,
                ]);
            }
        }
        Toastr::success('Success', 'Prices updated successfully');
        return redirect()->back();
    }

    
    // Update product
    public function update(Request $request)
    {
        $this->validate($request, [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'new_price' => 'required|numeric',
            'purchase_price' => 'required|numeric',
            'stock' => 'nullable|integer',
            'description' => 'required|string',
            'product_info' => 'required|string',
        ]);

        $product = Product::findOrFail($request->id);

        $input = $request->except(['image', 'proSize', 'proColor']);
        $input['slug'] = strtolower(preg_replace('/[\/\s]+/', '-', $request->name.'-'.$product->id));
        $input['status'] = $request->status ? 1 : 0;
        $input['topsale'] = $request->topsale ? 1 : 0;
        $input['flashsale'] = $request->flashsale ? 1 : 0;
        $input['feature_product'] = $request->feature_product ? 1 : 0;
        $input['pro_video'] = $this->getYouTubeVideoId($request->pro_video ?? '');

        $product->update($input);

        // Sync sizes and colors
        $product->sizes()->sync($request->proSize ?? []);
        $product->colors()->sync($request->proColor ?? []);

        // Upload images
        if ($request->hasFile('image')) {
            foreach ($request->file('image') as $image) {
                $name = time() . '-' . $image->getClientOriginalName();
                $name = strtolower(preg_replace('/\s+/', '-', $name));
                $uploadPath = 'public/uploads/product/';
                $image->move($uploadPath, $name);

                Productimage::create([
                    'product_id' => $product->id,
                    'image' => $uploadPath . $name,
                ]);
            }
        }

        Toastr::success('Success', 'Product updated successfully');
        return redirect()->route('products.index');
    }

 
    public function inactive(Request $request)
    {
        $inactive = Product::find($request->hidden_id);
        $inactive->status = 0;
        $inactive->save();
        Toastr::success('Success','Data inactive successfully');
        return redirect()->back();
    }
    public function active(Request $request)
    {
        $active = Product::find($request->hidden_id);
        $active->status = 1;
        $active->save();
        Toastr::success('Success','Data active successfully');
        return redirect()->back();
    }
    public function destroy(Request $request)
    {
        $delete_data = Product::find($request->hidden_id);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    }
    public function imgdestroy(Request $request)
    { 
        $delete_data = Productimage::find($request->id);
        File::delete($delete_data->image);
        $delete_data->delete();
        Toastr::success('Success','Data delete successfully');
        return redirect()->back();
    } 
    public function pricedestroy(Request $request)
    { 
        $delete_data = Productprice::find($request->id);
        $delete_data->delete();
        Toastr::success('Success','Product price delete successfully');
        return redirect()->back();
    }
    // Update deals / top sale
    public function update_deals(Request $request)
    {
        Product::whereIn('id', $request->input('product_ids'))
            ->update(['topsale' => $request->status]);

        return response()->json(['status' => 'success', 'message' => 'Hot deals product status changed']);
    }

    // Update feature product
    public function update_feature(Request $request)
    {
        Product::whereIn('id', $request->input('product_ids'))
            ->update(['feature_product' => $request->status]);

        return response()->json(['status' => 'success', 'message' => 'Feature product status changed']);
    }

    // Update general status
    public function update_status(Request $request)
    {
        Product::whereIn('id', $request->input('product_ids'))
            ->update(['status' => $request->status]);

        return response()->json(['status' => 'success', 'message' => 'Product status changed']);
    }

    public function getYouTubeVideoId($input)
    {
        // Check if the input is a valid YouTube video ID (11 characters long)
        if (preg_match('/^[a-zA-Z0-9_-]{11}$/', $input)) {
            return $input; // Return the ID directly if it's valid
        }
    
        // Regular expression to match YouTube video URLs
        $pattern = '/(?:https?:\/\/)?(?:www\.)?(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/';
        
        // Execute the regex pattern
        preg_match($pattern, $input, $matches);
        
        // Check if a match was found and return the video ID or null
        return isset($matches[1]) ? $matches[1] : null;
    }
}
