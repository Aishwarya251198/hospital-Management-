@php
    $mainmenu="Shipping Charges";
    $submenu="Shipping Charges";

@endphp
@extends('admin/admin_layout')

@section('container')
<div class="row">
    <div class="col-md-12">
        <!-- general form elements -->
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Add Shipping Charges</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form method="post" action="{{URL::to('admin/insertshipping')}}" enctype="multipart/form-data">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label for="exampleInputEmail1">Shipping Charge</label>
                <input type="number" name="shipping_charge" class="form-control" id="exampleInputEmail1" placeholder="Enter category name" required>
                @error('shipping_charge')
                <span class="text-danger">{{$message}}</span>
                @enderror
              </div>
              <div class="form-group">
                <label for="exampleInputPassword1">Description</label>
                <input type="text" name="description" class="form-control" id="exampleInputPassword1" placeholder="Enter Description">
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
