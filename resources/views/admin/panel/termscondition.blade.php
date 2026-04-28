@php
    $mainmenu="Panel Setting";
    $submenu="Terms & Conditions";

@endphp

@extends('admin/admin_layout')


@section('container')

<div class="row">
    <form action="{{URL::to('admin/updateterms',$termsconditions->name)}}" method="POST">
        @csrf
    <div class="col-md-12">
      <div class="card card-outline card-info">
        <div class="card-header">
          <h3 class="card-title">
            Terms & Conditions
          </h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body">
          <textarea name="terms" id="summernote" >
           {{$termsconditions->value}} 
          </textarea>
        </div>
        <div class="card-footer ">
            <button  class="btn btn-primary">Update</button>
          </div>
      </div>
    </div>
    <!-- /.col-->

@endsection
