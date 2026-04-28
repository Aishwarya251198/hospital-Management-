@php

    $mainmenu="Sub Categories";

    $submenu="Sub Categories";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">



    <div class="col-12">



            <div class="card">

              <div class="card-header">

                <h3 class="card-title">All Sub Categories Table</h3>

                <a href="{{URL::to('admin/addsubcategories')}}" class="btn btn-success float-right"><i class="fa fa-plus">&nbsp;&nbsp;Add Sub Category</i></a>

              </div>





              <div class="card-body">

                <table id="example1" class="table table-bordered table-striped">

                  <thead>

                  <tr>

                    <th>ID</th>

                    <th>Category Name</th>

                    <th>Sub Category Name</th>

                    <th>Subtitle</th>

                    <th>Image</th>

                    <th>Price</th>


                    <th>Action</th>



                  </tr>

                  </thead>

                  <tbody>



                       @foreach ($subcategory as $subcategories)



                  <tr>

                    <td>{{$subcategories->id}}</td>

                    <td>{{$subcategories->cname}}</td>

                    <td>{{$subcategories->subcategory}}</td>

                    <td>{{$subcategories->subtitle}}</td>



                    <td><a href="{{asset('uploads/subcategory'.'/'.$subcategories->image)}}" data-toggle="lightbox" data-title="{{$subcategories->subcategory}}"><img height="50" src="{{asset('uploads/subcategory'.'/'.$subcategories->image)}}"></a></td>
                    <td>{{$subcategories->price}}</td>

                    <td>

                      <a href="{{url('admin/edit_subcategories/')}}/{{$subcategories->id}}"><button type="button" class="btn btn-success">Edit</button></a>



                      @if($subcategories->status==1)

                          <a href="{{url('admin/subcategories/status/0')}}/{{$subcategories->id}}"><button type="button" class="btn btn-primary">Active</button></a>

                       @elseif($subcategories->status==0)

                          <a href="{{url('admin/subcategories/status/1')}}/{{$subcategories->id}}"><button type="button" class="btn btn-warning">Deactive</button></a>

                      @endif



                      <a href="{{url('admin/subcategories/delete//')}}/{{$subcategories->id}}"><button type="button" class="confirmation btn btn-danger">Delete</button></a>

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

