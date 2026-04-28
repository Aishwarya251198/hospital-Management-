@php
    $mainmenu="Brands";
    $submenu="Brands";

@endphp
@extends('admin/admin_layout')

@section('container')
<div class="row">
    <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Edit Brands</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form method="post" action="{{URL::to('admin/updatebrands',$brands->id)}}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label for="exampleInputEmail1">Brand Name</label>
                <input type="text" name="brand_name" class="form-control" value="{{$brands->brand_name}}" id="exampleInputEmail1" placeholder="Enter category name">
                @error('brand_name')
                <span class="text-danger">{{$message}}</span>
                @enderror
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
                {{$brands->image}}
                @error('image')
                <span class="text-danger">{{$message}}</span>
                @enderror
              </div>
              
            </div>
            <!-- /.card-body -->

            <div class="card-footer">
              <button type="submit" class="btn btn-primary">Submit</button>
              <a href="{{URL::to('admin/brands')}}" type="reset" class="btn btn-warning">Back </a>
            </div>
          </form>
        </div>
        <!-- /.card -->

       

       
      

      </div>

  @endsection