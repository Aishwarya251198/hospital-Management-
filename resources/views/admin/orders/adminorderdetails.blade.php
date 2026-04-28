@php
$mainmenu="Order Details";
$submenu="Order Details";

@endphp
@extends('admin/admin_layout')

@section('container')
<div class="row">

    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h5> Assing Delivery Boy</h5>
            </div>
            <form action="{{ URL::to('/deliveryAssing') }}" method="post">
                @csrf
                <div class="card-body row">

                    <div class="col-md-10 col-xs-10">
                        <div class="form-group">
                            @error('delivery_boy')
                            <span class="text-danger">{{ $message }}</span>
                            @enderror
                            <input id="id" class="form-control" type="hidden" name="id" required value="{{$orders->id}}" />
                            <select name="delivery_boy" class="custom-select form-control id=" exampleSelectBorder">
                               
                                @if ($orders->delivaryperson_id == null)
                                <option selected>Select Delivery Boy</option>
                                @elseif ($deliverys != null)
                                @foreach ($deliverys as $delivery => $value)
                                <option selected>{{$value['name']}}</option>
                                @endforeach
                                @else
                                @endif



                                @if ($deliverys != null)
                                @foreach ($deliverys as $delivery => $value)
                                <option value="{{$value['id']}}">{{$value['name']}}</option>
                            
                                @endforeach
                                @else
                                <tr class="vertical-align: cinter;">
                                    Empty List Boys
                                </tr>
                                @endif
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2 col-xs-2">
                        <input type="submit" name="submit" value="ASSING" class="btn btn-primary">
                    </div>

                    @if ($orders->delivaryperson_id != null)
                    @foreach ($deliverys as $delivery => $value)
                    @if ($orders->delivaryperson_id == $value['id'])
                    <h5>Already assign Delivery Boy <span> </span> Name : {{$value['name']}}</h5>
                    @endif
                    @endforeach
                    @endif

                </div>
            </form>
        </div>
        <div class="card">
            <div class="card-body">
                <table id="example1" class="table table-bordered">
                    <thead>
                        <tr>
                            <td>User Id</td>
                            <td>User Name</td>
                            <td>Email Id</td>
                            <td>Contact Number</td>
                            <td>State</td>
                            <td>City</td>
                            <td>Street Address</td>
                            <td>Pincode</td>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $orders->user_id }}</td>
                            @foreach ($users as $user)
                            @if ($orders->user_id == $user->id)
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->phone }}</td>
                            <td>{{ $user->state }}</td>
                            <td>{{ $user->city }}</td>
                            <td>{{ $user->address }}</td>
                            <td>{{ $user->pincode }}</td>
                            @endif
                            @endforeach
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Table</h3>
            </div>
            <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <td class="text-center">Image</td>
                            <td class="text-left">Product Name</td>
                            <td class="text-left">Brand</td>
                            <td class="text-left">Quantity</td>
                            <td class="text-right">Unit Mrp</td>
                            {{-- <td class="text-right">Total</td> --}}
                            {{-- <td class="text-right">Order Status</td> --}}
                        </tr>
                    </thead>
                    <tbody>
                        @php $total = 0 @endphp
                        @foreach ($orderdetails as $details)
                        {{-- @foreach ($data as $variant) --}}
                        {{--@if ($variant->id == $details->product_variant_id)--}}
                        @foreach ($products as $product)
                        @if ($product->id == $details->prodid)
                        <tr>
                            <td class="text-center"><a href="{{ URL::to('productdetails' . '/' . $product->id) }}">
                                    <img width="100px" height="100px"
                                        src="{{ asset('uploads/products/' . $product->image) }}"
                                        alt="{{ $product->image }}" title="{{ $product->image }}"
                                        class="img-thumbnail" /></a></td>
                            <td class="text-left"><a href="{{ URL::to('productdetails' . '/' . $product->id) }}">{{
                                    $product->name }}</a>
                                <br />
                                {{-- <small>Variant:{{ $variant->measurement }}{{ $variant->uname }}</small> --}}
                            </td>
                            <td class="text-left">
                                @foreach ($brands as $brandss)
                                @if ($brandss->id == $product->brand_id and !empty($product->brand_id)){{
                                $brandss->brand_name }}@endif
                                @endforeach
                            </td>
                            <td class="text-left">
                                {{ $details->quantity }}
                            </td>
                            {{-- <td class="text-right">
                                {{ '₹' . number_format((float)$details->price, 2, '.', '')}}
                                {{-- <br> --}}
                                {{-- <small>Price: {{ '₹' . number_format((float)$details->price, 2, '.', '') }}</small>
                                --}}
                            </td> --}}
                            <td class="text-right">
                                {{ '₹' . number_format((float)$details->sub_total, 2, '.', '') }}</td>
                            {{-- <td> @if ($details->active_status == 0)<span class="label label-danger">Failure</span>
                                @elseif ($details->active_status==1) <span class="label label-success">Success</span>
                                @endif</td> --}}
                        </tr>
                        @endif
                        @endforeach
                        {{-- @endif--}}
                        {{-- @endforeach --}}
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td class="text-right">
                                <strong>Delivery Charges </strong>
                            </td>
                            <td class="text-right">
                                <strong>{{'+ ₹'.number_format((float)$orders->delivery_charge, 2, '.', '')}}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="text-right" colspan="6">
                                <a href="{{ URL::to('adminorderinvoice' . '/' . $orders->id) }}"
                                    class="btn btn-info">Generate Invoice</a>
                                <span class="text-info">Total:</span>&nbsp;&nbsp; {{ '₹' .
                                number_format((float)$orders->final_total, 2, '.', '') }}
                                {{-- <br>
                                <span class="text-info">Delivery Charge:</span>&nbsp;&nbsp;
                                {{ '₹' . number_format((float)$orders->delivery_charge, 2, '.', '') }}
                                <br>
                                <span class="text-info">SubTotal:</span>&nbsp;&nbsp;
                                {{ '₹' . number_format((float)$orders->final_total, 2, '.', '') }} --}}

                            </td>
                            <td>

                            </td>
                        </tr>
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