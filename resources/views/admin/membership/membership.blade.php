@php

    $mainmenu="Membership";

    $submenu="Membership";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">



    <div class="col-12">



            <div class="card">

              <div class="card-header">

                <h3 class="card-title">All Membership Table</h3>

                <a href="{{URL::to('admin/addmembership')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Membership</i></a>

              </div>





              <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                  <thead>

                  <tr>

                    <th>ID</th>
                    <th>Type</th>
                    <th>Amount</th>
                    <th>Duration</th>
                    <th>Action</th>
                  </tr>

                  </thead>

                  <tbody>
                       @foreach ($memberships as $membership)
                  <tr>
                    <td>{{$membership->id}}</td>
                    <td>{{$membership->type}}</td>
                    <td>{{$membership->amount}}</td>
                    <td>{{$membership->duration}}</td>
                    <td>

                      <a href="{{url('admin/editmembership/')}}/{{$membership->id}}"><button type="button" class="btn btn-success">Edit</button></a>
                      <a href="{{url('admin/membership/delete/')}}/{{$membership->id}}"><button type="button" class="btn btn-danger">Delete</button></a>

                  </td>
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



