@php

    $mainmenu="Flash Sale";

    $submenu="Flash Sale";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">





    <div class="col-md-6">





        <div class="card card-primary">

            <div class="card-header">

              <h3 class="card-title">Add Flash Sale</h3>

            </div>

            <!-- /.card-header -->

            <!-- form start -->

            <form method="post" action="{{URL::to('admin/insertflashsale')}}" enctype="multipart/form-data">

              @csrf

              <div class="card-body">



                <div class="form-group">

                    <label for="exampleInputEmail1">Title</label>

                    <input type="text" name="title" class="form-control" id="exampleInputEmail1" placeholder="Enter Title">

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

                <h3 class="card-title">Flash Sale Table</h3>

              </div>





              <div class="card-body">

                <table id="banner" class="table table-bordered table-striped">

                  <thead>

                  <tr>





                    <th>ID</th>

                    <th>Action</td>
                    <th>Title</th>


                  </tr>

                  </thead>

                  <tbody>



                      @foreach ($flashsale as $list )



                  <tr>



                    <td>{{$list->id}}</td>

                    <td><a  href="{{URL::to('admin/flashsaledelete/'.$list->id)}}" class="confirmation"> <i class="fas fa-trash text-danger"></i></a></td>

                   

                    <td>{{$list->title}}</td>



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

      $("#banner").DataTable({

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



