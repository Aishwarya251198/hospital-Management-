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

            <h3 class="card-title">Edit Sub Categories</h3>

          </div>

          <!-- /.card-header -->

          <!-- form start -->

          <form method="post" action="{{URL::to('admin/update_subcategories',$subcategories->id)}}" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

                <div class="form-group">

                    <label for="exampleInputEmail1">Category Name</label>

                    <select name="category_id" class="form-control">

                      <option value="">Category Name</option>

                      @foreach($categories as $categorie)

                      <option value="{{$categorie->id}}" @if($subcategories->category_id==$categorie->id) selected @endif>{{$categorie->name}}</option>

                      @endforeach

                    </select>

                  </div>

              <div class="form-group">

                <label for="exampleInputEmail1">Name</label>

                <input type="text" name="subcategory" class="form-control" value="{{$subcategories->subcategory}}" id="exampleInputEmail1" placeholder="Enter category name">

                

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Sub Title</label>

                <input type="text" name="subtitle" value="{{$subcategories->subtitle}}" class="form-control" id="exampleInputPassword1" placeholder="Enter Subtitle">

              </div>

              <div class="form-group">

                <label for="exampleInputPassword1">Price</label>

                <input type="text" name="price" value="{{$subcategories->price}}" class="form-control" id="exampleInputPassword1" placeholder="Enter Price" required>

              </div>

              <div class="form-group">

                <h5> Description: </h5> <br>

                <div class="col-md-12">

                    <textarea name="description" value="{{$subcategories->description}}"id="summernote">
                    </textarea>

                </div>

            </div>

              <div class="form-group">

                <label for="exampleInputFile">Image</label>

                <div class="input-group">

                  <div class="custom-file">

                    <input type="file" name="image" onchange="loadImg()" class="custom-file-input" id="exampleInputFile">

                    <label class="custom-file-label" for="exampleInputFile">Choose file</label>

                  </div>

                  

                </div>

                <br>

                {{$subcategories->image}}

                @error('image')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>

              <div >

                <img  class="d-none m-3" height="200" id="frame" /><br>

            </div>



              

            </div>

            <!-- /.card-body -->



            <div class="card-footer">

              <button type="submit" class="btn btn-primary">Submit</button>

              <a href="{{URL::to('admin/subcategories')}}" type="reset" class="btn btn-warning">Back </a>

            </div>

          </form>

        </div>

        <!-- /.card -->



       



       

      



      </div>



  @endsection



  

@section('jquery')

<script>



  function loadImg(){

      $('#frame').attr('src', URL.createObjectURL(event.target.files[0]));



      $('#frame').removeClass('d-none');



  }



  </script>