@php

    $mainmenu="Payment";

    $submenu="Payment";



@endphp

@extends('admin/admin_layout')



@section('container')





<div class="row">

    <div class="col-md-12">



            <div class="card card-info">

              <div class="card-header">

                <h3 class="card-title">Payment Table</h3>

              </div>





              <div class="card-body">

                <table id="banner" class="table table-bordered table-striped">

                  <thead>

                  <tr>
                    <th>ID</th>
                    <th>User Id</th>
                    <th>Payment Id</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Membership Type</th>
                  </tr>
                  </thead>
                  <tbody>
                      @foreach ($payment as $list )
                  <tr>
                    <td>{{$list->id}}</td>
                    <td>{{$list->user_id}}</td>
                    <td>{{$list->payment_id}}</td>
                    <td>{{$list->email}}</td>
                    <td>{{$list->mobile}}</td>
                    <td>{{$list->name}}</td>
                    <td>{{$list->amount}}</td>
                    <td>{{$list->subscription_type}}</td>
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



