@php
    $mainmenu="Panel Setting";
    $submenu="About Us";

@endphp

@extends('admin/admin_layout')


@section('container')

<div class="row">
    <form action="{{URL::to('admin/updateaboutus',$aboutus->name)}}" method="POST">
        @csrf
    <div class="col-md-12">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h3 class="card-title">
            About Us
          </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <textarea name="aboutus" id="summernote">
             {{$aboutus->value}} 
          </textarea>
        </div>
      </div>
    </div>

      <div class="card-footer ">
        <button type="submit" class="btn btn-primary">Update</button>
      </div>
    </form>
  </div>

@endsection
