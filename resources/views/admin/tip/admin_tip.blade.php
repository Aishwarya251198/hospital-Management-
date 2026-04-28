@php

    $mainmenu="Tip";

    $submenu="Tip";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">



    <div class="col-12">



            <div class="card">

              <div class="card-header">

                <h3 class="card-title">All Tip Table</h3>

                <a href="{{URL::to('admin/addtip')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Tip</i></a>

              </div>





              <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                  <thead>

                  <tr>

                    <th>ID</th>

                    <th>Tip</th>
                    <th>Action</th>
                  </tr>

                  </thead>

                  <tbody>



                       @foreach ($tip as $list)



                  <tr>

                    <td>{{$list->id}}</td>

                    <td>{{$list->price}}</td>

                    <td>

                      <a href="{{url('admin/edittip/')}}/{{$list->id}}"><button type="button" class="btn btn-success">Edit</button></a>


                      <a href="{{url('admin/tip/delete/')}}/{{$list->id}}"><button type="button" class="btn btn-danger">Delete</button></a>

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



