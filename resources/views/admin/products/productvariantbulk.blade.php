@php

    $mainmenu="Bulk Product Variant";

    $submenu="Bulk Product Variant";



@endphp

@extends('admin/admin_layout')



@section('container')



<div class="row">



    <div class="col-md-6">



      <div class="card card-primary">

        <div class="card-header">

          <h3 class="card-title">Manage Prouduct Variants Bulk</h3>

        </div>



        <div class="card-body">



              <form action="{{URL::to('importproductvariant')}}" method="POST" enctype="multipart/form-data">

                @csrf

                <label>Select File</label>

                <input type="file" name="file" required>

                <br>

                <button class="btn btn-success">Import Products Variants Data</button>

                {{-- <a class="btn btn-warning" href="">Export User Data</a> --}}

            </form>

          </div>



          <div class="card-footer">

            <a href="{{URL::to('productvariant_instructions')}}" target="_blank" class="btn btn-danger">View Instructions</a>

            <a href="{{asset('uploads/ProductVariant.xlsx')}}" class="btn btn-warning" download>Download Excel</a>

          </div>







              <!-- /.card-body -->



            <!-- /.card -->

          </div>

          <!-- /.col -->





    </div>









</div>







@endsection



