@php
    $mainmenu="Registerd Users";
    $submenu="Registerd Users";

@endphp
@extends('admin/admin_layout')

@section('container')

<div class="row">

    <div class="col-12">

            <div class="card">
              <div class="card-header">
                <h3 class="card-title">All Registred User Table</h3>
              </div>


              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                  <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Number</th>
                    <th>Wallet Coins</th>
                    <th>Referral Code</th>
                    <th>Earned Referral Coins</th>
                    <th>Status</td>
                    <th>Registration Date</th>

                  </tr>
                  </thead>
                  <tbody>

                      {{-- @foreach ($user as $users )

                  <tr>
                    <td>{{$users->id}}</td>
                    <td>{{$users->name}}</td>
                    <td>{{$users->number}}</td>
                    <td style="color: rgb(27, 182, 27); font-weight:bold;">{{$users->amount}}</td>
                    <td>{{$users->refercode}}</td>
                    <td>{{$users->referamount}}</td>
                    <td> @if ($users->status == 1 )
                        <button  class="btn btn-success">Active</button>
                    @endif </td>
                    <td>{{$users->created_at}}</td>

                  </tr>

                  @endforeach --}}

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

