@php
$mainmenu="Orders";
$submenu="Orders";

@endphp
@extends('admin/admin_layout')

@section('container')

<div class="row">

  <div class="col-12">

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">All Orders Table</h3>
      </div>


      <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
          <thead>
            <tr>
              <th>Order ID</th>
              <th>Name</th>
              <th>Number</th>
              <th>Total</th>
              <th>Payment Method</th>
              <th>Payment Id</th>
              {{-- <th>Status</th> --}}
              <th>Active Status</th>
              <th>Order Date</th>
              <th>View</th>

            </tr>
          </thead>
          <tbody>

            @foreach ($orders as $order )

            <tr>
              <td>{{$order->id}}</td>

              <td>
                @foreach($users as $user)
                @if($user->id==$order->user_id)
                {{$user->name}}
                @endif
                @endforeach
              </td>
              <td>{{$order->mobile}}</td>
              <td>{{$order->total}}</td>
              <td>{{$order->payment_method}} </td>
              <td>{{$order->payment_id}} </td>
              {{-- <td>{{$order->status}}</td> --}}
              @if ($order->active_status == 0)
              <td>Received</td>
              @elseif ($order->active_status == 1)
              <td>Assing Delivered</td>
              @elseif ($order->active_status == 2)
              <td>Delivered</td>
              @endif
              <td>{{$order->created_at}}</td>
              <td><a class="btn btn-info" href="{{URL::to('adminorderdetails'.'/'.$order->id)}}">Details</a></td>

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