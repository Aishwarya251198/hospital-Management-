<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class AdminBrandsController extends Controller
{
    public function brands()
    {
        $brand = Brand::all();
        return view('admin.brand.admin_brand', compact('brand'));
    }
    public function add_brands()
    {

     return view('admin.brand.admin_addbrand');
    }

    public function insert_brands(Request $request)
    {

        $request->validate([
            'brand_name' => 'required|unique:brands,brand_name',
            'image' => 'required',
        ]);

        $brand = new Brand;

        if ($request->hasfile('image')) {
            // echo 'hi';
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;
            $image->move('uploads/brands/', $image_name);
            $brand->image = $image_name;
        }

        $brand->brand_name = $request->brand_name;
        $brand->save();

        return redirect('admin/brands');
    }


    public function edit_brands(Request $request,Brand $brand)
    {
        $id = $request->id;
        $brands = Brand::findOrFail($id);

        return view('admin.brand.admin_editbrand',compact('brands'));
    }


    public function update_brands(Request $request, Brand $brand)
    {
        $id = $request->id;



        $data = array(

            'brand_name'=>$request->brand_name,
            
        );
        $brand = Brand::findOrFail($id);

        if ($request->hasfile('image')) {
            // echo 'hi';
            $image = $request->file('image');
            $ext = $image->getClientOriginalExtension();
            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;
            $image->move('uploads/category/', $image_name);
            $brand->image = $image_name;
        }
        $brand->update($data);
        return redirect('admin/brands');

    }


    public function delete_brands(Request $request, $id)
    {
        $model = Brand::find($id);
        if (!empty($model->image)) {
            $path1 = public_path('uploads/brands/' . $model->image);
            if (file_exists($path1)) {
                unlink($path1);
            }
        }
        $model->delete();

        return redirect()->back()->with('msg', 'Brand Deleted');
    }

    public function status_brands(Request $request, $status, $id)
    {
        $model = Brand::find($id);
        $model->status = $status;
        $model->save();

        return redirect()->back()->with('msg', 'Brand status updated');
    }

}
