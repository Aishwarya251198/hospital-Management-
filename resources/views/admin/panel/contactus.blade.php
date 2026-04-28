@php
    $mainmenu="Panel Setting";
    $submenu="Contact Us";

@endphp

@extends('admin/admin_layout')


@section('container')

<div class="row">
    <form action="{{URL::to('admin/updatecontact',$contactus->name)}}" method="POST">
        @csrf
    <div class="col-md-12">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h3 class="card-title">
            Contact Us
          </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <textarea name="contactus" id="summernote">
             {{$contactus->value}} 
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
