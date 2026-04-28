@php

    $mainmenu="Customers";

    $submenu="All Customers";



@endphp

@extends('admin/admin_layout')



@section('container')



<div class="row">



    <div class="col-12">



            <div class="card card-info">

              <div class="card-header">

                <h3 class="card-title">All Customer Table</h3>

              </div>





              <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                  <thead>

                  <tr>

                    <th>ID</th>

                    <th>Name</th>

                   

                    <th>Email Id</th>

                    

                    <th>Registration Date</th> 

                  



                  </tr>

                  </thead>

                  <tbody>



                       @foreach ($user as $users )



                  <tr>

                    <td>{{$users->id}}</td>

                    <td>{{$users->name}}</td>

                

                    <td>{{$users->email}}</td>

                   

                    <td>{{$users->created_at}}</td>

                   

                  </tr>



                  @endforeach



                  </tfoot>

                </table>

              </div>

              <!-- /.card-body -->



            <!-- /.card -->

          </div>

          <!-- /.col -->





    </div>









</div>







@endsection



