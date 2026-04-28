<?php



namespace App\Http\Controllers\admin;



use App\Http\Controllers\Controller;

use App\Models\Categorie;

use App\Models\Subcategorie;





use Illuminate\Http\Request;

use Illuminate\Support\Facades\DB;



class AdminCategoriesController extends Controller

{

    //







    public function subcategories()

    {

        $subcategory = DB::table('categories')

        ->join('subcategories', 'categories.id','=','subcategories.category_id')

        ->select('subcategories.*','categories.name as cname')

        ->get();





    return view('admin.category.admin_subcategory',compact('subcategory'));



    }





    public function addsubcategories()

    {



        $categories = Categorie::all();

        return view('admin.category.admin_add_subcategory',compact('categories'));

    }





    public function insert_subcategories(Request $request)

    {



        $request->validate([

            'subcategory' => 'required|unique:subcategories,subcategory',

            'image' => 'required',

            'category_id' =>'required',

        ]);



        $subcategory = new Subcategorie;



        if ($request->hasfile('image')) {

            // echo 'hi';

            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/subcategory/', $image_name);

            $subcategory->image = $image_name;

        }

        $subcategory->category_id = $request->category_id;

        $subcategory->subcategory = $request->subcategory;

        $subcategory->subtitle = $request->subtitle;
        $subcategory->price = $request->price;

        $subcategory->description = $request->description;


        $subcategory->save();



        return redirect('admin/subcategories');

    }





    public function edit_subcategory(Request $request,Categorie $categorie)

    {

        $id = $request->id;

        $subcategories = Subcategorie::findOrFail($id);

        $categories = Categorie::all();

        return view('admin.category.admin_edit_subcategory',compact('subcategories','categories'));

    }







    public function update_subcategory(Request $request, Categorie $categorie)

    {

        $id = $request->id;

        $data = array(



            'subcategory'=>$request->subcategory,

            'subtitle'=>$request->subtitle,

            'category_id'=>$request->category_id,
            'category_id'=>$request->category_id,

            'category_id'=>$request->category_id,
            'price'=>$request->price,
            'description'=>$request->description,


        );

        $Subcategory = Subcategorie::findOrFail($id);



        if ($request->hasfile('image')) {

            // echo 'hi';

            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/subcategory/', $image_name);

            $Subcategory->image = $image_name;

        }

        $Subcategory->update($data);

        return redirect('admin/subcategories');



    }





    public function delete_subcategory(Request $request, $id)

    {

        $model = Subcategorie::find($id);

        if (!empty($model->image)) {

            $path1 = public_path('uploads/subcategory/' . $model->image);

            if (file_exists($path1)) {

                unlink($path1);

            }

        }

        $model->delete();



        return redirect()->back()->with('msg', 'Subcategory Deleted');

    }



    public function status_subcategory(Request $request, $status, $id)

    {

        $model = Subcategorie::find($id);

        $model->status = $status;

        $model->save();



        return redirect()->back()->with('msg', 'Subcategory status updated');

    }





    public function categories()

    {

        $category = Categorie::all();

        return view('admin.category.admin_category', compact('category'));

    }





    public function addcategories()

    {





        return view('admin.category.admin_addcategory');

    }



    public function insertcategories(Request $request)

    {



        $request->validate([

            'name' => 'required|unique:categories,name',

            'image' => 'required',

        ]);



        $category = new Categorie;



        if ($request->hasfile('image')) {

            // echo 'hi';

            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/category/', $image_name);

            $category->image = $image_name;

        }



        $category->name = $request->name;
        $category->price = $request->price;
        $category->description = $request->description;

        $category->subtitle = $request->subtitle;

        $category->save();



        return redirect('admin/categories');

    }





    public function edit(Request $request,Categorie $categorie)

    {

        $id = $request->id;

        $categories = Categorie::findOrFail($id);



        return view('admin.category.admin_editcategory',compact('categories'));

    }





    public function update(Request $request, Categorie $categorie)

    {

        $id = $request->id;

        $data = array(



            'name'=>$request->name,
            'price'=>$request->price,
            'description'=>$request->description,

            'subtitle'=>$request->subtitle,

        );

        $category = Categorie::findOrFail($id);



        if ($request->hasfile('image')) {

            // echo 'hi';

            $image = $request->file('image');

            $ext = $image->getClientOriginalExtension();

            $image_name = date('y-m-d') . '-' . rand() . '.' . $ext;

            $image->move('uploads/category/', $image_name);

            $category->image = $image_name;

        }

        $category->update($data);

        return redirect('admin/categories');



    }





    public function delete(Request $request, $id)

    {

        $model = Categorie::find($id);

        if (!empty($model->image)) {

            $path1 = public_path('uploads/category/' . $model->image);

            if (file_exists($path1)) {

                unlink($path1);

            }

        }

        $model->delete();



        return redirect()->back()->with('msg', 'Category Deleted');

    }



    public function status(Request $request, $status, $id)

    {

        $model = Categorie::find($id);

        $model->status = $status;

        $model->save();



        return redirect()->back()->with('msg', 'Category status updated');

    }

}

