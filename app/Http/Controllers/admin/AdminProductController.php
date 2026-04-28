<?php



namespace App\Http\Controllers\admin;



use App\Http\Controllers\Controller;

use App\Models\Brand;

use App\Models\Categorie;

use App\Models\Product;
use App\Models\Admin;
use App\Models\Productsvariant;

use App\Models\Subcategorie;

use App\Models\Unit;

use Illuminate\Http\Request;

use Illuminate\Support\Arr;

use Illuminate\Support\Facades\DB;

use App\Imports\ProductImport;

use App\Imports\ProductsvariantImport;

use Maatwebsite\Excel\Facades\Excel;









class AdminProductController extends Controller

{

    //

    //

    public function productbulk_instructions()

    {







        return view('admin.products.productinstructions');
    }



    public function productvariant_instructions()

    {

        return view('admin.products.productvariantinsructions');
    }



    public function productbulk(Request $request)

    {

        $products = Product::orderByDesc('id')->get();

        $categories = Categorie::all();

        $subcategories = Subcategorie::all();

        return view('admin.products.productbulkupload', compact('products', 'categories', 'subcategories'));
    }



    public function productvariantbulk(Request $request)
    {
        return view('admin.products.productvariantbulk');
    }



    public function import_product(Request $request)

    {
        Excel::import(new ProductImport, $request->file);
        return redirect()->back()->with('msg', 'Imported Successfully');
    }
    public function import_productvariant(Request $request)

    {
        Excel::import(new ProductsvariantImport, $request->file);
        return redirect()->back()->with('msg', 'Imported Successfully');
    }



    public function removeotherimage($key, $id)
    {



        $product = Product::find($id);
        if (!empty($product)) {

            if (!empty($product->other_image)) {

                $image = json_decode($product->other_image, true);

                if ($image[$key]) {

                    $path1 = public_path('uploads/products/' . $image[$key]);

                    if (file_exists($path1)) {

                        unlink($path1);
                    }
                }

                unset($image[$key]);
                $product->other_image = json_encode($image);
                if ($product->save()) {
                    return response()->json(['error' => false, 'message' => 'Image deleted']);
                } else {

                    return response()->json(['error' => true, 'message' => 'Image not deleted']);
                }
            } else {

                return response()->json(['error' => false, 'message' => 'Image not found']);
            }
        }
    }





    public function remove_product_variant($id)
    {



        $status = Productsvariant::find($id)->delete();

        if ($status) {

            return response()->json(['error' => false, 'message' => 'removed successfully']);
        } else {

            return response()->json(['error' => true, 'message' => 'Something went wrong']);
        }
    }



    public function addproductinstert(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->brand_id = $request->brand_id;
        $product->category_id = $request->category_id;
        $product->subcategory_id = $request->subcategory_id;
        $product->description = $request->description;
        $product->short_desc = $request->short_desc;

        if ($request->hasfile('image')) {
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;
            $image->move('uploads/products/', $image_name);
            $product->image = $image_name;
        }
        if (!empty($request->other_images)) {
            $files = [];
            if ($request->hasfile('other_images')) {
                foreach ($request->file('other_images') as $file) {
                    $name = date('y-m-d') . '-' . time() . rand(1, 100) . '.' . $file->getClientOriginalExtension();
                    $file->move('uploads/products/', $name);
                    $files[] = $name;
                }
            }
            $product->other_image = json_encode($files);
        }
        if ($product->save()) {
            for ($i = 0; $i < count($request->measurement_unit_id); $i++) {

                $variants[] = [
                    'product_id' => $product->id,
                    'measurement' => $request->measurement[$i],
                    'user_id' => session()->get('adminId'),
                    'measurement_unit_id' => $request->measurement_unit_id[$i],
                    'price' => $request->price[$i],
                    'discounted_price' => $request->discounted_price[$i],
                    'qty' => $request->qty[$i],
                    'stock' => $request->stock[$i],
                    'isavailable' => $request->isavailable[$i],
                    'stock_unit_id' => $request->stock_unit_id[$i]
                ];
            }
            $variantdata =  Productsvariant::insert($variants);
            if ($variantdata) {
                return redirect()->back()->with('msg', 'Product added');
            } else {
                return redirect()->back()->with('error', 'Product variant did not upload.');
            }
        } else {
            return redirect()->back()->with('error', 'Product did not upload');
        }
    }





    public function products()
    {
        $categories = Categorie::orderBy('name')->get();

        $subcategories = SubCategorie::orderBy('subcategory')->get();

        $units = Unit::all();

        $brands = Brand::where('status', 1)->get();



        return view('admin.products.admin_add_product', compact('categories', 'subcategories', 'units', 'brands'));
    }



    public function manageproduct()
    {
        $products = DB::table('products')->join('productsvariants', 'products.id', '=', 'productsvariants.product_id')

            ->leftjoin('categories', 'products.category_id', '=', 'categories.id')

            ->leftjoin('subcategories', 'products.subcategory_id', '=', 'subcategories.id')

            ->leftjoin('brands', 'products.brand_id', '=', 'brands.id')

            ->leftjoin('units', 'productsvariants.measurement_unit_id', 'units.id')

            ->select(
                'productsvariants.*',
                'products.*',
                'categories.name as category_name',
                'units.name as measurement_unit_name',

                'subcategories.subcategory as subcategory_name',
                'brands.brand_name as brand_name'
            )->orderByDesc('productsvariants.id')->get();
        $units = Unit::all();
        return view('admin.products.admin_manage_product', compact('products', 'units'));
    }



    public function delete_product(Request $request, $id)

    {
        $model = Product::find($id);
        if (!empty($model->image)) {

            $path1 = public_path('uploads/products/' . $model->image);

            if (file_exists($path1)) {

                unlink($path1);
            }
        }

        $model->delete();
        return redirect()->back()->with('msg', 'Product Deleted');
    }
    public function status_product(Request $request, $status, $id)

    {

        $model = Product::find($id);

        $model->status = $status;

        $model->save();



        return redirect()->back()->with('msg', 'Product status updated');
    }





    public function edit_product(Request $request)

    {

        $id = $request->id;

        $products = Product::findOrFail($id);

        $categories = Categorie::where('status', 1)->get();

        $subcategories = SubCategorie::where('status', 1)->get();

        $brands = Brand::where('status', 1)->get();

        $units = Unit::all();

        $productvariants = Productsvariant::where('product_id', $id)->get();





        $otherimage = array();



        if (!empty($products->other_image)) {

            $otherimage = json_decode($products->other_image);
        }



        return view('admin.products.admin_edit_product', compact('products', 'categories', 'subcategories', 'brands', 'units', 'productvariants', 'otherimage'));
    }



    public function update_product(Request $request, Product $product)

    {



        $id = $request->id;

        $data = array(
            'name' => $request->name,

            'subcategory_id' => $request->subcategory_id,

            'category_id' => $request->category_id,

            'brand_id' => $request->brand_id,

            'description' => $request->description,

            'short_desc' => $request->short_desc,

        );

        $product = Product::findOrFail($id);



        if ($request->hasfile('image')) {
            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/products/', $image_name);

            $product->image = $image_name;
        }



        if (!empty($request->other_images)) {





            $files = [];

            if ($request->hasfile('other_images')) {

                foreach ($request->file('other_images') as $file) {

                    $name = date('y-m-d') . '-' . time() . rand(1, 100) . '.' . $file->getClientOriginalExtension();

                    $file->move('uploads/products/', $name);

                    $files[] = $name;
                }
            }





            $product->other_image = json_encode($files);
        }





        for ($i = 0; $i < count($request->measurement_unit_id); $i++) {



            // if(!empty($request->productvariant_id[$i])){



            //     $varians = Productsvariant::where('id', $request->productvariant_id[$i])->first();

            //     $varians->product_id = $request->product_id;

            //     $varians->measurement =  $request->measurement[$i];

            //     $varians->measurement_unit_id =  $request->measurement_unit_id[$i];

            //     $varians->price =  $request->price[$i];

            //     $varians->discounted_price =  $request->discounted_price[$i];

            //     $varians->stock =  $request->stock[$i];

            //     $varians->isavailable =  $request->isavailable[$i];

            //     $varians->stock_unit_id =  $request->stock_unit_id[$i];

            //     $varians->save();



            // }else{



            //     $varians = new Productsvariant();

            //     $varians->product_id= $request->product_id;

            //     $varians->measurement =  $request->measurement[$i];

            //     $varians->measurement_unit_id =  $request->measurement_unit_id[$i];

            //     $varians->price =  $request->price[$i];

            //     $varians->discounted_price =  $request->discounted_price[$i];

            //     $varians->stock =  $request->stock[$i];

            //     $varians->isavailable =  $request->isavailable[$i];

            //     $varians->stock_unit_id =  $request->stock_unit_id[$i];

            //     $varians->save();



            // }



            $variants[] = [

                'id' => $request->productvariant_id[$i],

                'product_id' => $request->product_id,
                'user_id' => session()->get('adminId'),

                'measurement' => $request->measurement[$i],

                'measurement_unit_id' => $request->measurement_unit_id[$i],

                'price' => $request->price[$i],

                'discounted_price' => $request->discounted_price[$i],

                'qty' => $request->qty[$i],

                'stock' => $request->stock[$i],

                'isavailable' => $request->isavailable[$i],

                'stock_unit_id' => $request->stock_unit_id[$i]

            ];
        }







        Productsvariant::upsert($variants, ['id'], [
            'product_id', 'measurement', 'measurement_unit_id', 'price', 'discounted_price', 'qty', 'stock', 'isavailable', 'stock_unit_id'
        ]);







        $product->update($data);



        return redirect('admin/manageproduct')->with('msg', 'Updated Successfullly');
    }
}
