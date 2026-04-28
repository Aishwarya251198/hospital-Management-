@php
    $mainmenu="Panel Setting";
    $submenu="Privacy Policy";

@endphp

@extends('admin/admin_layout')


@section('container')

<div class="row">
    <form action="{{URL::to('admin/updateprivacy',$privacy->name)}}" method="POST">
        @csrf
    <div class="col-md-12">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h3 class="card-title">
            Privacy Policy
          </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <textarea name="privacy" id="summernote">
             {{$privacy->value}} 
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
