@php

    $mainmenu="Review";

    $submenu="Review";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">

    <div class="col-md-12">



            <div class="card card-info">

              <div class="card-header">

                <h3 class="card-title">Review Table</h3>

              </div>





              <div class="card-body">

                <table id="banner" class="table table-bordered table-striped">

                  <thead>

                  <tr>
                    <th>ID</th>
                    <th>Review By</th>
                    <th>Product</th>
                    <th>Review</th>
                    <th>Rate</th>
                    <th>Status</th>
                    <th>Action</td>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach ($review as $list )
                  <tr>
                    <td>{{$list->id}}</td>
                    <td>{{$list->reviewby}}</td>
                    <td>{{$list->product}}</td>
                    <td>{{$list->review}}</td>
                    <td>{{$list->rate}}</td>
                    <td>{{$list->status}}</td>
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



