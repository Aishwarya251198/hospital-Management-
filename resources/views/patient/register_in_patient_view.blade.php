@extends('template.main')

@section('title', $title)

@section('content_title',__('In Patient Department Registration'))
@section('content_description',__('Register New In Patients Department.'))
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
        <h3 class="box-title">{{__('IPD Registration Form')}}</h3>
    </div>
    <!-- /.box-header -->
    <!-- form start -->
    <form method="post" action="{{ route('save_inpatient') }}" class="form-horizontal">
        {{csrf_field()}}
        <div class="box-body">

            <div class="form-group">
                <label for="patient_id" class="col-sm-2 control-label">{{__('Registration No')}}<span style="color:red">*</span></label></label></label>
                <div class="col-sm-2">
                    <input type="text" required readonly class="form-control" name="reg_pid" id="patient_id">
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('Full Name')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required readonly class="form-control" name="reg_pname" id="patient_name"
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
                    <input type="text" required readonly class="form-control" name="reg_paddress" id="patient_address"
                        placeholder="Enter Patient Address ">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Telephone')}}</label>
                <div class="col-sm-10">
                    <input type="tel" readonly class="form-control" name="reg_ptel" id="patient_telephone"
                        placeholder="Patient Telephone Number">
                </div>
            </div>

            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('Doctor')}}</label>
                <div class="col-sm-10">
                    <select name="doctor"  class="form-control rounded-0 ddprod" id="doctor" required="">
                        <option value="0">Select Doctor Name</option>
                       @foreach( $userlist as $row )
                        <option value="{{ $row->id }}" data-chrge="{{ $row->drchrge }}" data-id="0">{{ $row->name }}</option>
                          @endforeach
                  </select>
                    </div>
            </div>
            <div class="form-group">
                <label for="inputEmail3" class="col-sm-2 control-label">{{__('Doctor Charge')}}</label>
                <div class="col-sm-10">
                    <input type="number" onkeypress="return isNumber(event)" class="form-control text-right amount drchrg"
                    name="drchrg" id="addmore[0][drchrg]" placeholder="Medicine Charge" value="0" required="" onkeyup="sum()" onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Medicine Charge')}}</label>
                <div class="col-sm-10">

                    <input type="number" onkeypress="return isNumber(event)" class="form-control text-right amount"
                        name="mdcnchrge" id="mdcnchrge" placeholder="Medicine Charge" required="" onkeyup="sum()" onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('File Charge')}}</label>
                <div class="col-sm-10">

                    <input type="number" onkeypress="return isNumber(event)" class="form-control text-right amount"
                        name="filecharge" id="filecharge" placeholder="File Charge" required="" onkeyup="sum()" onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__(' Sub Total Amount')}}</label>
                <div class="col-sm-10">
                        <input type="number" class="form-control text-right calculate" name="stot" id="stot"
                        placeholder="Sub Total Amount" required="" onkeyup="minus()" onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Advance Payment')}}</label>
                <div class="col-sm-10">
                    <input type="number"  class="form-control text-right calculate" name="advncpymnt" id="advncpymnt"
                        placeholder="Advance Payment" onkeyup="minus()" onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>
            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Total Amount')}}</label>
                <div class="col-sm-10">
                        <input type="number" class="form-control text-right calculate" name="ttlpymnt" id="ttlpymnt"
                        placeholder="Total Amount" required="" >
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Admit Date')}}</label>
                <div class="col-sm-10">
                    <input type="date"  class="form-control" name="admtdt" id="admtdt"
                        placeholder="Admit Date">
                </div>
            </div>
            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Discharge Date')}}</label>
                <div class="col-sm-10">
                    <input type="date"  class="form-control" name="dschrgdt" id="dschrgdt"
                        placeholder="Discharge Date">
                </div>
            </div>

            <div class="form-group">
                <label for="inputPassword3" class="col-sm-2 control-label">{{__('Occupation')}}</span></label>
                <div class="col-sm-10">
                    <input type="text" readonly class="form-control" name="reg_poccupation"
                        id="patient_occupation" placeholder="Enter Patient Occupation ">
                </div>
            </div>

            <!-- select -->
            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Sex')}}<span style="color:red">*</span></label>
                <div class="col-sm-2">
                    <select required disabled class="form-control" name="reg_psex" id="patient_sex">
                        <option value="Male">Male</option>
                        <option value="Female">Female</option>
                    </select>
                </div>
                <label for="patient_age" class="col-sm-2 control-label">{{__('Age')}}</label>
                <div class="col-sm-2">
                    <input type="text" readonly class="form-control" name="reg_page" id="patient_age"
                        placeholder="Enter Age">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Civil Condition')}}</label>
                <div class="col-sm-2">
                    <select required class="form-control" name="reg_ipcondition">
                        <option value="Single">Single</option>
                        <option value="Married">Married</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Birth Place')}}</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="reg_ipbirthplace" placeholder="Patient Birth place">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Nationality')}}</label>
                <div class="col-sm-2">
                    <select required class="form-control" name="reg_ipnation">
                        <option selected value="Indian">Indian</option>

                        <option value="other">other</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Religion')}}</label>
                <div class="col-sm-2">
                    <select required class="form-control" name="reg_ipreligion">
                        <option selected value="Buddhism">Buddhism</option>
                        <option value="Hinduism">Hinduism</option>
                        <option value="Islam">Islam</option>
                        <option value="Christianity">Christianity</option>
                        <option value="other">other</option>
                    </select>
                </div>
            </div>

            <!-- currency input type -->


            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Name of Patient/Guardian')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" name="reg_ipguardname"
                        placeholder="Enter Name of any responsible person of patient">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Address of Patient/Guardian')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" name="reg_ipguardaddress"
                        placeholder="Enter Address of any responsible person of patient">
                </div>
            </div>

        </div>


        <div class="box-header with-border">
            <h3 class="box-title">{{__('Ward Registration Form')}}</h3>
        </div>
        <div class="box-body">
            <div class="form-group">

                <label class="col-sm-2 control-label">{{__('Ward No')}}<span style="color:red">*</span></label>
                <div class="col-sm-2">
                    <select required class="form-control ward" name="reg_ipwardno">
                        <option value="0">Select Ward No.</option>
                        @if($data)
                        @foreach ($data as $x)
                                <option value="{{$x->ward_no}}" data-chrge="{{ $x->bedchrg }}" data-id="0">{{$x->ward_no}} ({{ucwords($x->name)}})</option>
                        @endforeach
                        @endif
                    </select>
                </div>
            </div>


            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Bed Charge')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">

                <input type="number" onkeypress="return isNumber(event)" class="form-control text-right amount"
                        name="hsptlchrge" id="addmore[0][hsptlchrg]" placeholder="Bed Charge"  onchange="return this.value = parseFloat(this.value).toFixed(2);">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('House Physician/Surgeon')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" name="reg_iphousedoc"
                        placeholder="Name of Physician/Surgeon">
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Approved Physician/Surgeon')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" name="reg_ipapprovedoc" id="approveDoc"
                        placeholder="Name of Physician/Surgeon">
                </div>
            </div>

        </div>

        <div class="box-header with-border">
            <h3 class="box-title">{{__('Admitting Officer - Notes')}}</h3>
        </div>


        <div class="box-body">
            <div class="form-group">
                <label for="dis1" class="col-sm-2 control-label">{{__('Disease')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <input type="text" required class="form-control" id="dis1" placeholder="Enter diagnosis of patient"
                    name="reg_admitofficer1" />
                </div>
            </div>

            <div class="form-group">
                <label class="col-sm-2 control-label">{{__('Duration of illness')}}<span style="color:red">*</span></label>
                <div class="col-sm-2">
                    <div class="input-group">
                        <span class="input-group-addon">{{__('Days:')}}</span>
                        <input type="number" required min="1" step="1" data-number-to-fixed="2" data-number-stepfactor="100"
                            class="form-control currency" name="reg_admitofficer2" id="dis2">
                    </div>
                </div>
            </div>

            <div class="form-group">
                <label for="dis3" class="col-sm-2 control-label">{{__('Mode of arises and current condition:')}}<span style="color:red">*</span></label>
                <div class="col-sm-10">
                    <textarea class="form-control" required name="reg_admitofficer3" id="dis3" rows="3" cols="100"
                        placeholder="Enter current condition of patient here"></textarea>
                </div>
            </div>

            <div class="form-group">
                <label for="dis4" class="col-sm-2 control-label">{{__('Certified by')}}<span style="color:red">*</span></label>
                <div class="col-sm-2">
                    <input type="text" readonly value="{{Auth::user()->id}} ({{ucWords(Auth::user()->name)}})" required class="form-control" id="dis4" placeholder="Select Your ID here"
                        name="reg_admitofficer4" />
                </div>
            </div>
        </div>
        <!-- /.box-body -->

        <div class="box-footer">
            <input type="submit" class="btn btn-info pull-right" value="Register">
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
<div style="padding:3%" class="row">
    <div class="col-md-1"></div>
    <div class="col-md-16">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{__('Register In Patient Details')}}</h3>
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
                                <th>{{__('Discharge')}}</th>
                                <th>{{__('Ward Id')}}</th>
                               

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($inpatient as $app)
                            <tr>
                                <td>{{$app->patient_id}}</td>
                                <td>{{Patients::find($app->patient_id)->name}}</td>
                                <td>{{$app->discharged}}</td>
                                <td>{{ucwords($app->ward_id)}}</td>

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
                        $("#drchrge").val(inp.drchrge);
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
