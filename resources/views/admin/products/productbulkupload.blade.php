@php

    $mainmenu="Product Bulk";

    $submenu="Product Bulk";



@endphp

@extends('admin/admin_layout')



@section('container')



<div class="row">



    <div class="col-md-6">



            <div class="card card-primary">

              <div class="card-header">

                <h3 class="card-title">Manage Prouduct Bulk</h3>

              </div>



                <div class="card-body">

                  <form action="{{URL::to('importform')}}" method="POST" enctype="multipart/form-data">

                    @csrf

                    <label>Select File</label>

                    <br>

                    <input type="file" name="file" required>



                    <br>

                    <button class="btn btn-success mt-3">Import Products Data</button>

                    {{-- <a class="btn btn-warning" href="">Export User Data</a> --}}

                </form>



                </div>



                <div class="card-footer">

                  <a href="{{URL::to('productbulk_instructions')}}" target="_blank" class="btn btn-danger">View Instructions</a>

                  <a href="{{asset('uploads/products.xlsx')}}" class="btn btn-warning" download>Download Excel</a>

                </div>













              <!-- /.card-body -->



            <!-- /.card -->

          </div>

          <!-- /.col -->





    </div>





    <div class="col-12">



      <div class="card">

        <div class="card-header">

          <h3 class="card-title">All Products Table</h3>



        </div>





        <div class="card-body">

          <table id="example1" class="table table-bordered table-striped">

            <thead>

            <tr>

              <th>ID</th>

              <th>Name</th>

              <th>Categories</th>

            </th>Subcategory</th>





            </tr>

            </thead>

            <tbody>



                 @foreach ($products as $product)



            <tr>

              <td>{{$product->id}}</td>

              <td>{{$product->name}}</td>

              @foreach ($categories as $category)



               @if($product->category_id==$category->id)

               <td>

               {{$category->name}}

              </td>

                @endif

               @endforeach







              @foreach ($subcategories as $subcategory)



               @if($product->subcategory_id==$subcategory->id)

               <td>

               {{$subcategory->subcategory}}

              </td>

               @endif

               @endforeach













            </tr>



            @endforeach



            </tfoot>

          </table>

        </div>

        <!-- /.card-body -->



      <!-- /.card -->

    </div>

    <!-- /.col -->





</div>



</div>







@endsection



