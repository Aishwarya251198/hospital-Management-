@php
    $mainmenu="Brands";
    $submenu="Brands";

@endphp
@extends('admin/admin_layout')

@section('container')


<div class="row">

    <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Brands Table</h3>
                <a href="{{URL::to('admin/addbrands')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Brand</i></a>
              </div>


              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    
                    <th>Image</th>

                    <th>Action</th>

                  </tr>
                  </thead>
                  <tbody>

                       @foreach ($brand as $brands)

                  <tr>
                    <td>{{$brands->id}}</td>
                    <td>{{$brands->brand_name}}</td>
                    

                    <td> <a href="{{asset('uploads/brands'.'/'.$brands->image)}}" data-toggle="lightbox" data-title="{{$brands->brand_name}}" > <img height="50" src="{{asset('uploads/brands'.'/'.$brands->image)}}"> </a></td>
                    <td>
                      <a href="{{url('admin/editbrands/')}}/{{$brands->id}}"><button type="button" class="btn btn-success">Edit</button></a>

                      @if($brands->status==1)
                          <a href="{{url('admin/brands/status/0')}}/{{$brands->id}}"><button type="button" class="btn btn-primary">Active</button></a>
                       @elseif($brands->status==0)
                          <a href="{{url('admin/brands/status/1')}}/{{$brands->id}}"><button type="button" class="btn btn-warning">Deactive</button></a>
                      @endif

                      <a href="{{url('admin/brands/delete/')}}/{{$brands->id}}"><button type="button" class="btn btn-danger">Delete</button></a>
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

