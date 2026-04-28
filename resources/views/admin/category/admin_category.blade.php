@php

    $mainmenu="Categories";

    $submenu="Categories";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">



    <div class="col-12">



            <div class="card">

              <div class="card-header">

                <h3 class="card-title">All Categories Table</h3>

                <a href="{{URL::to('admin/addcategories')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Category</i></a>

              </div>





              <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                  <thead>

                  <tr>

                    <th>ID</th>

                    <th>Name</th>

                    <th>Subtitle</th>

                    <th>Image</th>
                    <th>Price</th>



                    <th>Action</th>



                  </tr>

                  </thead>

                  <tbody>



                       @foreach ($category as $categories)



                  <tr>

                    <td>{{$categories->id}}</td>

                    <td>{{$categories->name}}</td>

                    <td>{{$categories->subtitle}}</td>



                    <td> <a href="{{asset('uploads/category'.'/'.$categories->image)}}" data-toggle="lightbox" data-title="{{$categories->name}}" > <img height="50" src="{{asset('uploads/category'.'/'.$categories->image)}}"> </a></td>
                    <td>{{$categories->price}}</td>

                    <td>

                      <a href="{{url('admin/editcategories/')}}/{{$categories->id}}"><button type="button" class="btn btn-success">Edit</button></a>



                      @if($categories->status==1)

                          <a href="{{url('admin/categories/status/0')}}/{{$categories->id}}"><button type="button" class="btn btn-primary">Active</button></a>

                       @elseif($categories->status==0)

                          <a href="{{url('admin/categories/status/1')}}/{{$categories->id}}"><button type="button" class="btn btn-warning">Deactive</button></a>

                      @endif



                      <a href="{{url('admin/categories/delete/')}}/{{$categories->id}}"><button type="button" class="confirmation btn btn-danger">Delete</button></a>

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



