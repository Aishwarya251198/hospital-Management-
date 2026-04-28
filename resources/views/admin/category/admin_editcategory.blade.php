@php

    $mainmenu="Categories";

    $submenu="Categories";



@endphp

@extends('admin/admin_layout')



@section('container')

<div class="row">

    <div class="col-md-12">

        <!-- general form elements -->

        <div class="card card-primary">

          <div class="card-header">

            <h3 class="card-title">Edit Categories</h3>

          </div>

          <!-- /.card-header -->

          <!-- form start -->

          <form method="post" action="{{URL::to('admin/updatecategories',$categories->id)}}" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

              <div class="form-group">

                <label for="exampleInputEmail1">Name</label>

                <input type="text" name="name" class="form-control" value="{{$categories->name}}" id="exampleInputEmail1" placeholder="Enter category name" required>

                @error('name')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Sub Title</label>

                <input type="text" name="subtitle" value="{{$categories->subtitle}}" class="form-control" id="exampleInputPassword1" placeholder="Enter Subtitle">

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Price</label>

                <input type="text" name="price" class="form-control" value="{{$categories->price}}" id="exampleInputPassword1" placeholder="Enter Price" required>

              </div>

              <div class="form-group">

                <h5> Description: </h5> <br>

                <div class="col-md-12">

                    <textarea name="description" value="{{$categories->description}}" id="summernote">
                    </textarea>

                </div>

            </div>

              <div class="form-group">

                <label for="exampleInputFile">Image</label>

                <div class="input-group">

                  <div class="custom-file">

                    <input type="file" name="image" class="custom-file-input" id="exampleInputFile">

                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>

                  </div>

                  

                </div>

                <br>

                {{$categories->image}}

                @error('image')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>

              

            </div>

            <!-- /.card-body -->



            <div class="card-footer">

              <button type="submit" class="btn btn-primary">Submit</button>

              <a href="{{URL::to('admin/categories')}}" type="reset" class="btn btn-warning">Back </a>

            </div>

          </form>

        </div>

        <!-- /.card -->



       



       

      



      </div>



  @endsection