@extends('template.main')

@section('title', $title)

@section('content_title',__('Pharmacy Billing'))
@section('content_description',__('Pharmacy Billing.'))
@section('breadcrumbs')

<ol class="breadcrumb">
    <li><a href="{{route('dash')}}"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
    <li class="active">Here</li>
</ol>
@endsection
@php
use App\Patients;
use App\Ward;
@endphp

@section('main_content')
{{--  patient registration  --}}

<div @if (session()->has('regpsuccess') || session()->has('regpfail')) style="margin-bottom:0;margin-top:3vh" @else
    style="margin-bottom:0;margin-top:8vh" @endif class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        @if (session()->has('regpsuccess'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            {{session()->get('regpsuccess')}}
        </div>
        @endif
        @if (session()->has('regpfail'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-ban"></i> Error!</h4>
            {{session()->get('regpfail')}}
        </div>
        @endif

    </div>
    <div class="col-md-1"></div>

</div>



<div class="box box-info" id="reginpatient2" style="display:none">
    <div class="box-header with-border">
        <h3 class="box-title">{{__('Pharmacy Billing')}}</h3>
    </div>
    <!-- /.box-header -->
    <!-- form start -->
    <form method="post" action="{{ route('save_billing') }}" class="form-horizontal">
        {{csrf_field()}}
        <div class="box-body">

            <div class="form-group">
                <label for="patient_id" class="col-sm-2 control-label">{{__('Registration No')}}<span style="color:red">*</span></label></label></label>
                <div class="col-sm-2">
                    <input type="text" required readonly class="form-control" name="patientno" id="patient_id">
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('Full Name')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required readonly class="form-control" name="pname" id="patient_name"
                        placeholder="Enter Patient Full Name">
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('UIN Number')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required readonly class="form-control" name="reg_pnic" id="patient_nic"
                        placeholder="National Identity Card Number">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Address')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required readonly class="form-control" name="adrs" id="patient_address"
                        placeholder="Enter Patient Address ">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Telephone')}}</label>
                <div class="col-sm-10">
                    <input type="tel" readonly class="form-control" name="mblnmbr" id="patient_telephone"
                        placeholder="Patient Telephone Number">
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('Doctor')}}</label>
                <div class="col-sm-10">
                    <select name="doctor"  class="form-control rounded-0 prod" id="doctor" required="">
                        <option value="0">Select Doctor Name</option>
                       @foreach( $userlist as $row )
                        <option value="{{ $row->id }}" data-id="0">{{ $row->name }}</option>
                          @endforeach
                  </select>
                    </div>
            </div>





            <!-- currency input type -->



        </div>


        <table class="table table-bordered" id="dynamicTable">

            <tr>

                <th>Item Name</th>


                <th>QTY</th>

                <th>Price</th>


                <th>Tax</th>

                <th>Amount</th>


                <th>Action</th>

            </tr>

            <tr>

                <td>

                    <select id="addmore[0][medicinename]" name="addmore[0][medicinename]"

                        class="form-control prod" autocomplete="addmore[0][medicinename]">

                        <option value="0">Select</option>

                        @foreach ($prodlist as $prod)



                            <option id="{{ $prod->id }}" value="{{ $prod->medicinename }}"

                                data-price="{{ $prod->price }}" data-tax="{{ $prod->tax }}" data-id="0">{{ $prod->medicinename }}</option>

                        @endforeach

                    </select>


                </td>

                <td><input type="number" style="text-align: right" id="addmore[0][qty]"

                        name="addmore[0][qty]" placeholder="Enter your QTY" class="form-control ddqty" />

                </td>

                <td><input type="number" style="text-align: right" id="addmore[0][price]"

                        name="addmore[0][price]" placeholder="Enter your price"

                        class="form-control priceclass" /></td>



                <td><select id="addmore[0][tax]" name="addmore[0][tax]" class="form-control tax">

                        <option value="0">GST 0 [0%]</option>

                        <option value="5">GST 5 [5%]</option>

                        <option value="12">GST 12 [12%]</option>

                        <option value="18">GST 18 [18%]</option>

                        <option value="28">GST 28 [28%]</option>

                    </select></td>

                <td><input type="number" style="text-align: right" id="addmore[0][amt]"

                        name="addmore[0][amt]" placeholder="Enter your Amt" readonly

                        class="form-control subtot amtclass" /></td>




                <td><button type="button" style="padding-left: 18px" name="add" id="add"

                        class="btn btn-success btn-sm"><i class="fa fa-plus"></i> </button>

                </td>

            </tr>

            <tfoot>


                <tr>

                    <td colspan="3" align="right"><b></b></td>

                    <td>

                        <div class="mx-auto">

                            <strong>Discount</strong>

                    </td>

                    <td><input type="number" id="discount" name="discount" style="text-align: right" class="discount" >

                    </td>

                </tr>

                <tr>

                    <td colspan="3" align="right"><b></b></td>

                    <td>

                        <div class="mx-auto">

                            <strong>Total Amount</strong>

                    </td>

                    <td><input type="text" id="tot" name="tot" style="text-align: right" readonly class="txtchg amtclss" readonly>

                    </td>

                </tr>

                <tr>

                    <td colspan="3" align="right"><b></b></td>

                    <td class="text-right">

                        <table border="0px">

                            <tr>

                                <td> <input type="text" id="cgstlbl" name="cgstlbl" placeholder="CGST%"

                                        class="form-control bg-white" disabled />

                                </td>

                            </tr>

                            <tr>

                                <td><input type="text" id="sgstlbl" name="sgstlbl" placeholder="SGST%"

                                        class="form-control bg-white" disabled /></td>

                            </tr>


                             <tr>

                                <td><input type="text" placeholder="Sub Total"

                                    class="form-control bg-white" disabled />

                                </td>

                            </tr>


                            <tr>

                                <td><input type="text" id="gtotlbl" name="gtotlbl" readonly

                                        placeholder="Grand Total" class="form-control bg-white gtot" disabled />

                                </td>

                            </tr>

                        </table>

                    </td>

                    <td class="text-right">

                        <table border="0px">

                            <tr>

                                <td> <input type="text" id="cgst" style="text-align: right" readonly

                                        name="cgst" placeholder="CGST" class="form-control" />

                                </td>

                            </tr>

                            <tr>

                                <td><input type="text" id="sgst" style="text-align: right" name="sgst"

                                        placeholder="SGST" class="form-control" readonly /></td>

                            </tr>

                             <tr>

                                 <tr>

                                    <td><input type="text" id="stot" style="text-align: right" name="othercharges"

                                        placeholder="Sub Total" class="form-control" readonly /></td>

                            </tr>

                            </tr>
                            <tr>

                                <td><input type="text" style="text-align: right" id="gtot" name="gtot"

                                        readonly placeholder="gtot" class="form-control" />

                                </td>

                            </tr>

                        </table>

                    </td>

                </tr>

            </tfoot>

        </table>
        <div class="box-footer">
            <input type="submit" class="btn btn-info pull-right" value="Confirm">
            <input type="reset" class="btn btn-default" value="Cancel">
        </div>

</div>
</form>



<div class="row mt-5 pt-5">
    <div class="col-md-1"></div>
    <div class="col-md-10">
<div class="box box-info" id="reginpatient1">
    <div class="box-header with-border">
        <h3 class="box-title">{{__('Enter Patient Registration No.')}}</h3>
    </div>
    <!-- /.box-header -->
    <div class="box-body">
        <div class="form-group">
            <label for="pID" class="control-label" style="font-size:18px">{{__('Patient Registration No or Appointment No:')}}</label>
                <input type="number" required class="form-control" onchange="registerinpatientfunction()" id="pID"
                    placeholder="Enter Patient Registration No" />
        </div>
        <div class="form-group">
                <button type="button" class="btn btn-info" onclick="registerinpatientfunction()">{{__('Enter')}}</button>
        </div>
        {{-- </div> --}}
    </div>
    <!-- /.box-body -->

    <div class="box-footer">

    </div>
    <!-- /.box-footer -->
</div>
<div class="row">
    <!-- right column -->
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{__('Pharmacy Billing Details')}}</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">

                    <br>
                    <table id="example1" class="table table-bordered table-striped dataTable" role="grid"
                        aria-describedby="example1_info">
                        <thead>
                            <tr>
                                <th>{{__('Patient Registration Number.')}}</th>
                                <th>{{__('Patient Name.')}}</th>
                                <th>{{__('Total')}}</th>
                                <th>{{__('Action')}}</th>


                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($offexp as $data)
                            <tr>
                                <td>{{ $data->patientno }}</td>

                                <td>{{ $data->pname }}</td>

                                <td>{{ $data->gtot }}</td>
                                <td>

                                    <a href="{{ route('printinvoice', $data->patientno) }}" target="_blank"> <i
                                            class="fa fa-print text-info"></i>
                                    </a>

                                </td>
                            </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-1"></div>
    <!-- /.box-body -->
</div>
    </div>
</div>

<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-1.12.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery-editable-select@2.2.5/src/jquery-editable-select.js"></script>
<script type="text/javascript">
    $('#addmore[0][medicinename]').editableSelect();
</script>

<script type="text/javascript">

    var i = 0;

    $("#add").click(function() {

        ++i;

        $("#dynamicTable").append('<tr><td><select  class="form-control prod"  name="addmore[' +i + '][medicinename]"  id="addmore[' +i + '][medicinename]"><option value="0">Select</option>@foreach($prodlist as $prod)<option data-price="{{$prod->price}}" data-hsn="{{$prod->tax}}" data-id='+i+' id="{{$prod->id}}" value="{{$prod->medicinename}}">{{$prod->medicinename}}</option>@endforeach</select></td><td><input type="number" id="addmore[' +

            i + '][qty]" style="text-align: right" placeholder="Enter your Qty" name="addmore[' + i +

            '][qty]" class="form-control ddqty" /></td><td><input type="number" id="addmore[' + i +

            '][price]" style="text-align: right" placeholder="Enter your price" name="addmore[' + i +

            '][price]" class="form-control priceclass" /></td><td><select id="addmore[' + i +

            '][tax]" name="addmore[' + i +

            '][tax]" class="form-control tax"><option value="0">GST 0 [0%]</option><option value="5">GST 5 [5%]</option><option value="12">GST 12 [12%]</option><option value="18">GST 18 [18%]</option><option value="28">GST 28 [28%]</option></select></td><td><input type="number" name="addmore[' +

            i +

            '][amt]" readonly id="addmore[' + i +

            '][amt]" style="text-align: right" placeholder="Enter your Amt" class="form-control subtot amtclass" /></td><td><button type="button" class="btn btn-danger remove-tr">Remove</button></td></tr>'

        );

    });

    $(document).on('click', '.remove-tr', function() {

        $(this).parents('tr').remove();

        calc_total();

    });

    $(document).on('change', '.amtclass', function() {

        calc_total();

    });

    $(document).on('change', '.priceclass', function() {

        this.value = parseFloat(this.value).toFixed(2);

    });


    $(document).on('change', '.amtclass', function() {

        this.value = parseFloat(this.value).toFixed(2);

    });

    function calc_total() {

        grandTotal = 0.0;

        $('.subtot').each(function() {

            grandTotal += Number($(this).val());

        });

       $('#tot').val(grandTotal.toFixed(2));

    }

    $('#sgst').keyup(function(ev) {

        //GST Amount = ( Original Cost * GST% ) / 100

        //Net Price = Original Cost + GST Amount

        var amount = $('#tot').val();

        var gst_percent = $(this).val();

        var gst_amt = (Number(amount * $(this).val())) / 100;

        var gst = (Number(gst_amt)) / 100;

    //alert(gst);

        $('#igstlbl').val(gst.toFixed(2) + " %");

        $('#igst').val(gst.toFixed(2) + " %");

        $('#cgst').val(gst.toFixed(2) + " %");

        var tot_price = Number(amount) + Number(gst_amt);

        $('#stot').val(tot_price.toFixed(2));

    });

    $(document).on('change', '.tax', function() {

        gst = $(this).val();
        gst_tst = (Number(gst)) / 2;


        var amount = $('#tot').val();
        //alert(amount);


        nTaxval = (Number(amount * gst_tst)) / 100;

       $('#cgst').val(nTaxval.toFixed(2));


        $('#sgst').val(nTaxval.toFixed(2));

        //GST Amount = (Value of supply x GST%)/100

        //Price to be charged = Value of supply + GST Amount

        var gst_amt = (Number(amount * gst_tst)) / 100;


      $('#cgstlbl').val("CGST " + $(this).val()/2 + "[" + $(this).val()/2 + "% ]");
      $('#sgstlbl').val("SGST " + $(this).val()/2 + "[" + $(this).val()/2 + "% ]");
      $('#stot').val(((parseFloat(amount) + parseFloat(nTaxval) + parseFloat(nTaxval))) .toFixed(2));
      $('#gtot').val(((parseFloat(amount) + parseFloat(nTaxval) + parseFloat(nTaxval))) .toFixed(2));
    });


    $(document).on('change', '.discount', function() {

        gst = $(this).val();
        gst_tst = (Number(gst)) / 2;

        var amount = $('#tot').val();
        nTaxval = (Number(amount * gst_tst)) / 100;

//GST Amount = (Value of supply x GST%)/100
//Price to be charged = Value of supply + GST Amount
var stot = $('#stot').val();
var gst_amt = (Number(amount * gst_tst)) / 100;
var discount = $('#discount').val();

totladiscount = (Number(stot - discount));


$('#gtot').val(((parseFloat(totladiscount))).toFixed(2));

});

    $(document).on('change', '.ddqty', function() {

        id = $(this).attr("id");

        var qty = document.getElementById('addmore[' + i + '][qty]').value;

        var uprice = document.getElementById('addmore[' + i + '][price]').value;

        document.getElementById('addmore[' + i + '][amt]').value = parseFloat(qty * uprice).toFixed(2);

        calc_total();

    });

    $(document).on('change', '.priceclass', function() {

        id = $(this).attr("id");

        var qty = document.getElementById('addmore[' + i + '][qty]').value;

        var uprice = document.getElementById('addmore[' + i + '][price]').value;

        //alert(qty);

        //alert(uprice);

        document.getElementById('addmore[' + i + '][amt]').value = parseFloat(qty * uprice).toFixed(2);

        calc_total();

    });

    $(document).on('change', '.taxclass', function() {

        id = $(this).attr("id");

        var qty = document.getElementById('addmore[' + i + '][qty]').value;

        var uprice = document.getElementById('addmore[' + i + '][price]').value;

        var tax = document.getElementById('addmore[' + i + '][tax]').value;

        var tot = parseFloat(qty * uprice).toFixed(2);

        //Tax amount = Value inclusive of tax X tax price ÷ (100+ tax price)

        var amt = (parseFloat(tot) * parseFloat(tax) / (100 + parseFloat(tax)));

        //alert(amt);

        document.getElementById('addmore[' + i + '][amt]').value = parseFloat(amt).toFixed(2);

        calc_total();

    });

    $(document).ready(function() {

        $(document).on('change', '.prod', function() {

            var id = $(this).find(':selected')[0].id;

            var uprice = $(this).children('option:selected').data('price');
            var tax = $(this).children('option:selected').data('tax');

            var dynamicID = $(this).children('option:selected').data('id');

            document.getElementById('addmore['+ dynamicID +'][price]').value=uprice;
            document.getElementById('addmore['+ dynamicID +'][tax]').value=uprice;


        });

    });

</script>

<script>
    function registerinpatientfunction() {

        var x, text;
        x = $('#pID').val();

        patientid=x;
        if (x > 0)
        {
            var data=new FormData;
            data.append('pNum',x);
            data.append('_token','{{csrf_token()}}');
            $.ajax({
                type: "post",
                url: "{{route('regInPatient')}}",
                data: data,
                processData: false,
                contentType: false,
                cache: false,
                error: function(data){
                    console.log(data);
                },
                success: function (inp) {
                    if(inp.exist){
                        console.log(inp.name);
                        $("#patient_name").val(inp.name);
                        $("#patient_age").val(inp.age);
                        $("#patient_sex").val(inp.sex);
                        $("#patient_telephone").val(inp.telephone);
                        $("#patient_nic").val(inp.nic);
                        $("#patient_address").val(inp.address);
                        $("#patient_occupation").val(inp.occupation);
                        $("#patient_id").val(inp.id);
                        $("#hsptlchrge").val(inp.hsptlchrge);
                        $("#mdcnchrge").val(inp.mdcnchrge);
                        $("#admtdt").val(inp.admtdt);
                        $("#dschrgdt").val(inp.dschrgdt);

                        $("#ttlpymnt").val(inp.ttlpymnt);
                        $("#advncpymnt").val(inp.advncpymnt);


                        $("#reginpatient2").slideDown(1000);
                        $("#reginpatient1").slideUp(1000);

                    }else{
                        console.log('not found');
                        alert("Please Enter a Valid Admitted Patient Registration Number or Appointment Number!");
                    }
                }
            });
            }else{
                alert("Please Enter a Valid Registration Number!");
            }
    }

</script>


@endsection
