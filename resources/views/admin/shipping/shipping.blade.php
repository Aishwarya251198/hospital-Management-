@php
    $mainmenu="Shipping Charges";
    $submenu="Shipping Charges";

@endphp
@extends('admin/admin_layout')

@section('container')


<div class="row">

    <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Shipping Charges Table</h3>
                <a href="{{URL::to('admin/addshipping')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Category</i></a>
              </div>


              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Shipping Charge</th>
                    <th>Description</th>
                    

                    <th>Action</th>

                  </tr>
                  </thead>
                  <tbody>

                       @foreach ($shippings as $shipping)

                  <tr>
                    <td>{{$shipping->id}}</td>
                    <td>{{$shipping->shipping_charge}}</td>
                    <td>{{$shipping->description}}</td>

                    
                    <td>
                      <a href="{{url('admin/editshipping/')}}/{{$shipping->id}}"><button type="button" class="btn btn-success">Edit</button></a>

                     
                      <a href="{{url('admin/shipping/delete/')}}/{{$shipping->id}}"><button type="button" class="confirmation btn btn-danger">Delete</button></a>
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

