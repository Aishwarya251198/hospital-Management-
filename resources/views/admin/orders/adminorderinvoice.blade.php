@php
$mainmenu="Order Details";
$submenu="Order Details";
@endphp
@extends('admin/admin_layout')

@section('container')
<div class="container">
    <div class="card-header">
        Order No:
        <strong>#{{$orders->id}}</strong>
        <span class="float-right"> <strong>Date:</strong> {{$orders->created_at}}</span>
    </div>
    <div class="card-body">

        <div class="row mb-4">
            <div class="col-sm-6">
                <h6 class="mb-3"><b>From:</b></h6>
                <address>
                    <div class="footer-logo mb-25">
                        <img src="{{asset('assets/img/logo/logo1.png')}}" width="150" height="90" alt="">
                    </div><br>
                    Email: info@pawangrocery.com<br>
                    Customer Care : +91 +918574907725<br>
                </address>
            </div>

            <div class="col-sm-6">
                <h6 class="mb-3"><b>To:</b></h6>
                <address>
                    <div class="footer-logo mb-25">

                    </div>
                    @foreach($users as $user)
                    @if($orders->user_id==$user->id)
                    <strong>{{$user->name}}</strong><br>
                    {{$user->address}}, , {{$user->pincode}}, {{$user->city}},{{$user->state}} Deliver to home<br>
                    <strong>{{$user->phone}}</strong><br>
                    <strong>{{$user->email}}</strong><br>
                    @endif
                    @endforeach
                </address>
            </div>
        </div>
        <div class="table-responsive-sm">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Sr No.</th>
                        <th>Name</th>
                        <th>Unit</th>
                        <th>Qty</th>
                        <th class="text-right">SubTotal (₹)</th>
                    </tr>
                </thead>
                <tbody>
                    @php $total = 0; $i=1; @endphp
                    @foreach($orderdetails as $details)
                    {{-- @foreach($data as $variant) --}}
                    {{-- @if($variant->id==$details->product_variant_id) --}}
                    @foreach($products as $product)
                    @if($product->id==$details->prodid)
                    <tr>
                        <td>{{$i}}</td>
                        <td>{{$product->name}}</td>
                        <td>{{$details->variant}}</td>
                        <td>{{ $details->quantity }}</td>
                        <td class="text-right">{{'₹'.number_format((float)$details->sub_total, 2, '.', '')}}</td>
                    </tr>

                    @endif
                    @endforeach
                    {{-- @endif
                    @endforeach --}}
                    @php $i=$i+1; @endphp
                    @endforeach
                </tbody>

            </table>
        </div>
        <div class="row">
            <div class="col-lg-4 col-sm-5 ml-auto">
                <table class="table table-clear">
                    <tbody>
                        {{-- <tr>
                            <td class="left">
                                <strong>Subtotal</strong>
                            </td>
                            <td class="right">$8.497,00</td>
                        </tr>
                        <tr>
                            <td class="left">
                                <strong>Discount (20%)</strong>
                            </td>
                            <td class="right">$1,699,40</td>
                        </tr>
                        <tr>
                            <td class="left">
                                <strong>VAT (10%)</strong>
                            </td>
                            <td class="right">$679,76</td>
                        </tr>--}}
                        <tr>
                            <td class="text-right">
                                <strong>Delivery Charges </strong>
                            </td>
                            <td class="text-right">
                                <strong>{{'+ ₹'.number_format((float)$orders->delivery_charge, 2, '.', '')}}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-right">
                                <strong>Total</strong>
                            </td>
                            <td class="text-right">
                                <strong> &nbsp; {{'₹'.number_format((float)$orders->final_total, 2, '.', '')}}</strong>
                            </td>
                        </tr>
                    </tbody>
                </table>

            </div>

        </div>
        <div class="col-sm-6 float-right">
            <div class="row no-print float-right">
                <div class="col-xs-12">
                    <form><button type="button" value="Print this page" onclick="printpage();" class="btn btn-info"><i
                                class="fa fa-print"></i> Print</button>
                    </form>
                    <script language="javascript">
                        function printpage()
                        {
                            window.print();
                        }
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
</div>



@endsection