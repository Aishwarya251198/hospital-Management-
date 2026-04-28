@php

    $mainmenu="User Setting";

    $submenu="Change Password";



@endphp



@extends('admin/admin_layout')





@section('container')



@if (session()->has('msg')) <center>

<label ><p class="text-success">

{{session()->get('msg')}}

</p></label></center>@endif



<div class="row">

<div class="col-12">



    <div class="card card-primary">

        <div class="card-header">

          <h3 class="card-title">Change Your Password</h3>

        </div>

        <!-- /.card-header -->

        <!-- form start -->

        <form action="{{URL::to('admin/changecurretpassword')}}" method="POST" >

            @csrf

          <div class="card-body">





            <div class="form-group">

                <label for="exampleInputName1">Name*</label> <label><p class="text text-danger">@error('name')

                    {{$message}}

                @enderror</p></label>

                <input type="name" name="name" class="form-control"  value="{{$user->name}}" id="exampleInputName1" placeholder="Enter Name" required>

              </div>



            <div class="form-group">

                <label for="exampleInputName1">Email*</label> <label><p class="text text-danger">@error('email')

                    {{$message}}

                @enderror</p></label>

                <input type="email" name="email" class="form-control"  value="{{$user->email}}" id="exampleInputName1" placeholder="Enter Email" required>

              </div>
              <div class="form-group">

                <label for="exampleInputName1">Old Password*</label> <label><p class="text text-danger">@error('oldpassword')

                        {{$message}}
                @enderror</p></label>

                <input type="password" name="old_password" class="form-control"  id="exampleInputName1" placeholder="Enter old password" required>
              </div>

              <div class="form-group">

                <label for="exampleInputName1">New Password*</label>

                <label><p class="text text-danger">@error('new_password')

                    {{$message}}

            @enderror</p></label>

                <input type="password" name="new_password" class="form-control"  id="exampleInputName1" placeholder="Enter new Password" required>

              </div>

              <div class="form-group">

                <label for="exampleInputName1">Confirm Password*</label>

                <label><p class="text text-danger">@error('confirm_password')

                    {{$message}}

            @enderror</p></label>

                <input type="password" name="confirm_password" class="form-control"  id="exampleInputName1" placeholder="Enter Confirm Password" required>

              </div>





          <div class="card-footer">

            <button type="submit" class="btn btn-primary">Submit</button>

          </div>

        </form>

      </div>

      <!-- /.card -->

</div>



</div>



@endsection

