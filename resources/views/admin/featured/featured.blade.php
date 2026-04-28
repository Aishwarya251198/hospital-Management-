@php
    $mainmenu="Feature Sections";
    $submenu="Feature Sections";

@endphp
@extends('admin/admin_layout')

@section('container')


<div class="row">


    <div class="col-md-6">


        <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Add Feature Sections Image</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form method="post" action="{{URL::to('admin/insertfeature')}}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">

                <div class="form-group">
                    <label>Products</label>
                    <select name="product_id[]" class="form-control"  multiple="multiple"  required>
                      <option value="">---Select Product---</option>
                      @foreach($products as $product)
                      <option value="{{$product->id}}">{{$product->name}}</option>
                      @endforeach

                    </select>
                  </div>

                  <div class="form-group">
                    <label>Stage</label>
                    <select name="stage" class="form-control" required>
                      <option value="">Select Stage</option>
                     
                      <option value="1">1</option>
                      <option value="2">2</option>
                      <option value="3">3</option>
                      

                    </select>
                  </div>


              
                <div class="form-group">
                  <label for="exampleInputFile">Slider Image *</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" name="banner_image" class="custom-file-input" onchange="loadImg()" accept="image/*" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                  </div>
                  @error('banner_image')
                  <span class="text-danger">{{$message}}</span>
                  @enderror
                </div>


                <div >
                    <img  class="d-none m-3" height="200" id="frame" /><br>
                </div>


                <div class="form-group">
                    <label for="exampleInputEmail1">Title</label>
                    <input type="text" name="title" class="form-control" id="exampleInputEmail1" placeholder="Enter Title">
                  </div>



                  <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="3" placeholder="Enter Description"></textarea>
                  </div>


              </div>
              <!-- /.card-body -->

              <div class="card-footer">
                <button type="submit" class="btn btn-primary">Submit</button>
              </div>
            </form>
          </div>
          <!-- /.card -->






    </div>

    <div class="col-md-12">

            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Featured Table</h3>
              </div>


              <div class="card-body">
                <table id="homeslider" class="table table-bordered table-striped">
                  <thead>
                  <tr>


                    <th>ID</th>
                    <th>Action</td>
                        <th>Stage</td>
                        <th>Products</th>
                        <th>Image</th>
                   
                    <th>Title</th>
                    <th>Description</th>



                  </tr>
                  </thead>
                  <tbody>

                      @foreach ($sliders as $list )

                  <tr>

                    <td>{{$list->id}}</td>
                    <td><a  href="{{URL::to('admin/featuredelete/'.$list->id)}}" class="confirmation"> <i class="fas fa-trash text-danger"></i></a></td>
                    <td>{{$list->stage}}</td>
                    <td>
                        @foreach(explode(',',$list->product_id) as $products_id)
                        @foreach($products as $product)
                        @if($product->id==$products_id)
                        <li>{{$product->name}}</li>
                    
                    
                         @endif
                        @endforeach
                        @endforeach
                    </td>
                   
                    

                    <td><a href="{{ asset('uploads/featured/'.$list->banner_image) }}" data-toggle="lightbox" data-title="{{$list->title}}">
                        <img height="50" src="{{ asset('uploads/featured/'.$list->banner_image) }}" alt="" > </a> </td>
                    
                    
                    <td>{{$list->title}}</td>
                    <td>{{$list->description}}</td>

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


@section('jquery')


<script>

    function loadImg(){
        $('#frame').attr('src', URL.createObjectURL(event.target.files[0]));

        $('#frame').removeClass('d-none');

    }

    </script>

<script>
    $(function () {
      $("#homeslider").DataTable({
        "responsive": true, "lengthChange": true, "autoWidth": false,
        "ordering":false,
        "buttons": ["copy", "csv", "excel", "pdf", "print", "colvis"]
      }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
      $('#example2').DataTable({
        "paging": true,
        "lengthChange": false,
        "searching": false,
        "ordering": true,
        "info": true,
        "autoWidth": false,
        "responsive": true,
      });
    });
    </script>


@endsection

