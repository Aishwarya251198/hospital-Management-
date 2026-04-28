@php
    $mainmenu="Promo code";
    $submenu="Promo code";

@endphp
@extends('admin/admin_layout')

@section('container')


<div class="row">


    <div class="col-md-6">


        <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Add Promo Code</h3>
            </div>
            <!-- /.card-header -->
            <!-- form start -->
            <form method="post" action="{{URL::to('admin/insertpromocode')}}" enctype="multipart/form-data">
              @csrf
              <div class="card-body">

                <div class="row">
                <div class="col-md-6">
                    <div class="form-group ">
                        <label for="exampleInputEmail1">Promo Code</label>
                        <input type="text" name="promo_code" class="form-control" id="exampleInputEmail1" placeholder="Enter Title">
                    </div>
    
                </div>
                <div class="col-md-6">

                    
                <div class="form-group">
                    <label>Message</label>
                    <input type="text" name="message" class="form-control" placeholder="Enter Message">
                </div>
              

                </div>
             
            </div>
            
            <div class="row">
                <div class="col-md-6">
                <div class="form-group">
                    <label for="exampleInputEmail1">Start Date</label>
                    <input type="date" name="start_date" class="form-control" id="exampleInputEmail1">
                  </div>
                </div>
                 <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">End Date</label>
                    <input type="date" name="end_date" class="form-control" id="exampleInputEmail1">
                  </div>
                 </div>
            </div>
                     
                 
                <div class="row">
                    <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">No. Of Users</label>
                    <input type="number" name="no_of_users" class="form-control" id="exampleInputEmail1" placeholder="No Of Users">
                  </div>
                    </div>
                    <div class="col-md-6">

                  <div class="form-group">
                    <label for="exampleInputEmail1">Minimum Order Amount</label>
                    <input type="number" name="minimum_order_amount" class="form-control" id="exampleInputEmail1" placeholder="Minimum Order Amount">
                  </div>
                    </div>
                </div>

                
                <div class="row">
                <div class="col-md-6">
                  <div class="form-group">
                    <label for="exampleInputEmail1">Discount</label>
                    <input type="number" name="discount" class="form-control" id="exampleInputEmail1" placeholder="Discount">
                  </div>
                </div>

                    <div class="col-md-6">

                  <div class="form-group">
                    <label for="exampleInputEmail1">Discount Type</label>
                    <select name="discount_type" class="form-control" id="exampleInputEmail1">
                        <option value="">Select</option>
                        <option value="Percentage">Percentage</option>
                        <option value="Amount">Amount</option>
                    </select> 
                  </div>
                    </div>
                </div>



                
                <div class="row">
                <div class="col-md-6">  
                  <div class="form-group">
                    <label for="exampleInputEmail1">Maximum Discount Amount</label>
                    <input type="number" name="max_discount_amount" class="form-control" id="exampleInputEmail1" placeholder="Maximum Discount Amount">
                  </div>
                </div>

                <div class="col-md-6">

                  <div class="form-group">
                    <label for="exampleInputEmail1">Repeat Usage</label>
                    <select name="repeat_usage" class="form-control" id="exampleInputEmail1">
                     <option value="">Select</option>
                     <option value="Allowed">Allowed</option>
                     <option value="Not Allowed">Not Allowed</option>
                    </select>   
                  </div>
                </div>
                </div>

                  <div class="form-group">
                    <label for="exampleInputEmail1">No. Of Repeat Usage</label>
                    <input type="number" name="no_of_repeat_usage" class="form-control" id="exampleInputEmail1" placeholder="No. Of Repeat Usage">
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
                <h3 class="card-title">Home slider Table</h3>
              </div>


              <div class="card-body">
                <table id="homeslider" class="table table-bordered table-striped">
                  <thead>
                  <tr>


                    <th>ID</th>
                    <th>Action</td>
                    <th>Promo Code</th>
                    <th>Message</th>
                    <th>Start Date</th>
                    <th>End date</th>
                    <th>No Of Users</th>
                    <th>Min Order Amount</th>
                     <th>Max Order Amount</th>
                     <th>Discount</th>
                    <th>Discount Type</th>
                    <th>Repeat Usage</th>
                    <th>No Of Repeat Usage</th>


                  </tr>
                  </thead>
                  <tbody>

                       @foreach ($promocodes as $promocode )

                  <tr>

                    <td>{{$promocode->id}}</td>
                    <td><a  href="{{URL::to('admin/promocodedelete/'.$promocode->id)}}" class="confirmation"> <i class="fas fa-trash text-danger"></i></a></td>
                    <td>{{$promocode->promo_code}}</td>
                    <td>{{$promocode->message}}</td>
                    <td>{{$promocode->start_date}}</td>
                    <td>{{$promocode->end_date}}</td>
                    <td>{{$promocode->no_of_users}}</td>
                    <td>{{$promocode->minimum_order_amount}}</td>
                    <td>{{$promocode->max_discount_amount}}</td>
                    <td>{{$promocode->discount}}</td>
                    <td>{{$promocode->discount_type}}</td>
                    <td>{{$promocode->repeat_usage}}</td>
                    <td>{{$promocode->no_of_repeat_usage}}</td>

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

