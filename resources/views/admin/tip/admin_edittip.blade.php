@php

    $mainmenu="Tip";

    $submenu="Tip";



@endphp

@extends('admin/admin_layout')



@section('container')

<div class="row">

    <div class="col-md-12">

        <!-- general form elements -->

        <div class="card card-primary">

          <div class="card-header">

            <h3 class="card-title">Edit Tip</h3>

          </div>

          <!-- /.card-header -->

          <!-- form start -->

          <form method="post" action="{{URL::to('admin/updatetip',$tip->id)}}" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

              <div class="form-group">

                <label for="exampleInputEmail1">Tip</label>

                <input type="text" name="price" class="form-control" value="{{$tip->price}}" id="exampleInputEmail1" placeholder="Enter Tip">

                @error('price')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>



            </div>

            <!-- /.card-body -->



            <div class="card-footer">

              <button type="submit" class="btn btn-primary">Submit</button>

              <a href="{{URL::to('admin/tip')}}" type="reset" class="btn btn-warning">Back </a>

            </div>

          </form>

        </div>

        <!-- /.card -->













      </div>



  @endsection
