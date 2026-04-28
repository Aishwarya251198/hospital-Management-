@php

    $mainmenu="Membership";

    $submenu="Membership";



@endphp

@extends('admin/admin_layout')



@section('container')

<div class="row">

    <div class="col-md-12">

        <!-- general form elements -->

        <div class="card card-primary">

          <div class="card-header">

            <h3 class="card-title">Edit Membership</h3>

          </div>

          <!-- /.card-header -->

          <!-- form start -->

          <form method="post" action="{{URL::to('admin/updatemembership',$membership->id)}}" enctype="multipart/form-data">

            @csrf

            <div class="card-body">

              <div class="form-group">

                <label for="exampleInputEmail1">Type</label>

                <input type="text" name="type" class="form-control" value="{{$membership->type}}" id="exampleInputEmail1" placeholder="Enter Type">

                @error('type')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>
              <div class="form-group">

                <label for="exampleInputEmail1">Amount</label>

                <input type="text" name="amount" class="form-control" value="{{$membership->amount}}" id="exampleInputEmail1" placeholder="Enter Amount">

                @error('amount')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>
              <div class="form-group">

                <label for="exampleInputEmail1">Duration</label>

                <input type="text" name="duration" class="form-control" value="{{$membership->duration}}" id="exampleInputEmail1" placeholder="Enter Duration">

                @error('duration')

                <span class="text-danger">{{$message}}</span>

                @enderror

              </div>
             

             

              

            </div>

            <!-- /.card-body -->



            <div class="card-footer">

              <button type="submit" class="btn btn-primary">Submit</button>

              <a href="{{URL::to('admin/Membership')}}" type="reset" class="btn btn-warning">Back </a>

            </div>

          </form>

        </div>

        <!-- /.card -->



       



       

      



      </div>



  @endsection