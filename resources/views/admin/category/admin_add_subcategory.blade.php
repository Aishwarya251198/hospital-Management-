@php

    $mainmenu="Sub Categories";

    $submenu="Sub Categories";



@endphp

@extends('admin/admin_layout')



@section('container')

<div class="row">

    <div class="col-md-12">

        <!-- general form elements -->

        <div class="card card-primary">

          <div class="card-header">

            <h3 class="card-title">Add Sub Categories</h3>

          </div>

          <!-- /.card-header -->

          <!-- form start -->

          <form method="post" action="{{URL::to('admin/insert_subcategories')}}" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

                <div class="form-group">

                    <label for="exampleInputEmail1">Category Name</label>

                    <select name="category_id" class="form-control" required>

                        <option value="">Category Name</option>

                        @foreach($categories as $categorie)

                        <option value="{{$categorie->id}}">{{$categorie->name}}</option>

                        @endforeach

                    </select>

                    {{-- @error('name')

                    <span class="text-danger">{{$message}}</span>

                    @enderror --}}

                  </div>

              <div class="form-group">

                <label for="exampleInputEmail1">Sub Category Name</label>

                <input type="text" name="subcategory" class="form-control" id="exampleInputEmail1" placeholder="Enter category name" required>

                {{-- @error('name')

                <span class="text-danger">{{$message}}</span>

                @enderror --}}

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Sub Title</label>

                <input type="text" name="subtitle" class="form-control" id="exampleInputPassword1" placeholder="Enter Subtitle" required>

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Price</label>

                <input type="text" name="price" class="form-control" id="exampleInputPassword1" placeholder="Enter Price" required>

              </div>

              <div class="form-group">

                <h5> Description: </h5> <br>

                <div class="col-md-12">

                    <textarea name="description" id="summernote">
                    </textarea>

                </div>

            </div>

              <div class="form-group">

                <label for="exampleInputFile">Image</label>

                <div class="input-group">

                  <div class="custom-file">

                    <input type="file" name="image" onchange="loadImg()" accept="image/*" class="custom-file-input" id="exampleInputFile" required>

                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>

                  </div>



                </div>

                {{-- @error('image')

                <span class="text-danger">{{$message}}</span>

                @enderror --}}

              </div>



              <div >

                <img  class="d-none m-3" height="200" id="frame" />

            </div>





            </div>

            <!-- /.card-body -->



            <div class="card-footer">

              <button type="submit" class="btn btn-primary">Submit</button>

            </div>

          </form>

        </div>

        <!-- /.card -->













      </div>



  @endsection







