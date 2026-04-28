@php
    $mainmenu="New offer images";
    $submenu="New offer images";

@endphp
@extends('admin/admin_layout')

@section('container')


<div class="row">


    <div class="col-md-6">


        <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Add New offer images Image</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form method="post" action="{{URL::to('admin/insertnewoffer')}}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">

                <div class="form-group">
                    <label>Category</label>
                    <select name="category" class="form-control">
                      <option value="">Category Name</option>
                      @foreach($categories as $categorie)
                      <option value="{{$categorie->id}}">{{$categorie->name}}</option>
                      @endforeach

                    </select>
                  </div>

                  <div class="form-group">
                    <label>Sub Category</label>
                    <select name="subcategory" class="form-control">
                      <option value="">Sub Category Name</option>
                      @foreach($subcategories as $subcategorie)
                      <option value="{{$subcategorie->id}}">{{$subcategorie->subcategory}}</option>
                      @endforeach

                    </select>
                  </div>
                <div class="form-group">
                  <label for="exampleInputFile">Slider Image *</label>
                  <div class="input-group">
                    <div class="custom-file">
                      <input type="file" name="image" required class="custom-file-input" onchange="loadImg()" accept="image/*" id="exampleInputFile">
                      <label class="custom-file-label" for="exampleInputFile">Choose file</label>
                    </div>
                  </div>
                  @error('image')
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

    <div class="col-md-6">

            <div class="card card-info">
              <div class="card-header">
                <h3 class="card-title">Offer slider Table</h3>
              </div>


              <div class="card-body">
                <table id="homeslider" class="table table-bordered table-striped">
                  <thead>
                  <tr>


                    <th>ID</th>
                    <th>Action</td>
                        <th>Image</th>
                    <th>Category</th>
                    <th>Subcategory</th>
                    <th>Title</th>
                    <th>Description</th>



                  </tr>
                  </thead>
                  <tbody>

                      @foreach ($sliders as $list )

                  <tr>

                    <td>{{$list->id}}</td>
                    <td><a  href="{{URL::to('admin/newofferdelete/'.$list->id)}}" class="confirmation"> <i class="fas fa-trash text-danger"></i></a></td>
                    <td><a href="{{ asset('uploads/offer/'.$list->image) }}" data-toggle="lightbox" data-title="{{$list->title}}">
                        <img height="50" src="{{ asset('uploads/offer/'.$list->image) }}" alt="" > </a> </td>
                    @foreach($categories as $category)
                    @if($list->category_id==$category->id)
                    <td>{{$category->name}}</td>
                    @endif
                    @endforeach
                    @foreach($subcategories as $subcategory)
                    @if($list->sub_category_id==$subcategory->id)
                    <td>{{$subcategory->subcategory}}</td>
                    @endif
                    @endforeach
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

