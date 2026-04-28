@php
    $mainmenu="Products";
    $submenu="Manage Product";

@endphp
@extends('admin/admin_layout')

@section('container')

<div class="row">

    <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Manage Prouduct</h3>
              </div>

             


              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Product Name</th>
                    <th>Category Name</th>
                    <th>Subcategory Name</th>
                    <th>Measurement</td>
                    <th>Stock</th>
                    <th>Availability</th>
                    <th>Image</th>
                    <th>Descripton</th>
                    <th>Action</td>
                    <th>Created date</th>

                  </tr>
                  </thead>
                  <tbody>

                      @foreach ($products as $product )

                  <tr style=" @if ($product->status==0)
                       background-color: #FF8B72;
                  @endif

                  @if ($product->isavailable !="Available")
                  background-color: #F3EE45;
                  @endif

                  ">
                    <td>{{$product->id}}</td>
                    <td>{{$product->name}}</td>

                      <td> {{$product->category_name}}</td>
                      <td>{{$product->subcategory_name}}</td>
                      <td>{{$product->measurement.' '.$product->measurement_unit_name}}</td>
                        <td>{{$product->stock.' '}} @foreach ($units as $unit )
                            @if ($unit->id == $product->stock_unit_id)
                             {{$unit->name}}
                            @endif
                       @endforeach</td>

                       <td>{{$product->isavailable}}</td>

                    <td><a href="{{ asset('uploads/products/'.$product->image) }}" data-toggle="lightbox" data-title="{{$product->name}}">
                      <img height="50" src="{{ asset('uploads/products/'.$product->image) }}" alt="" > </a> </td>
                    <td>{!! $product->description !!} </td>
                    <td>
                      <a href="{{url('admin/editproducts/')}}/{{$product->id}}"><button type="button" class="btn btn-success">Edit</button></a>

                      @if($product->status==1)
                          <a href="{{url('admin/products/status/0')}}/{{$product->id}}"><button type="button" class="btn btn-primary">Active</button></a>
                       @elseif($product->status==0)
                          <a href="{{url('admin/products/status/1')}}/{{$product->id}}"><button type="button" class="btn btn-warning">Deactive</button></a>
                      @endif

                      <a href="{{url('admin/products/delete/')}}/{{$product->id}}"><button type="button" class="confirmation btn btn-danger">Delete</button></a>
                  </td>
                    <td>{{$product->created_at}}</td>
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

