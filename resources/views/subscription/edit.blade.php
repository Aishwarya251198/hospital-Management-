@extends('template.main')

@section('title', $title)

@section('content_title',__("Edit Subscription"))
@section('content_description',__("Edit Subscription"))
@section('breadcrumbs')

<ol class="breadcrumb">
    <li><a href="{{route('dash')}}"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
    <li class="active">Here</li>
</ol>
@endsection

@section('main_content')

<div style="margin-top:1vh;padding:3%" class="pb-0 row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        @if (session()->has('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-check"></i> Success!</h4>
            {{session()->get('success')}}
        </div>
        @endif
        @if (session()->has('fail'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
            <h4><i class="icon fa fa-ban"></i> Error!</h4>

            {{session()->get('fail')}}
        </div>
        @endif
        <div class="box box-info">
            <div class="box-header with-border">
                <h3 class="box-title">{{__('Edit Subscription')}}</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->

            <form method="POST" action="{{ route('update', $profile->id)}}" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="name">{{__('Name')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="name" required id="name" type="text"
                                placeholder="Name" value="{{$profile->name}}">
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="frequency">{{__('Frequency')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <select class="form-control" name="frequency" id="frequency">

                                <option>---Select Frequency----</option>

                                <option value="Month"> Month</option>
                                <option value="Year"> Year</option>

                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="price">{{__('Price')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" required name="price" id="price" type="number"
                                placeholder="" value="{{$profile->price}}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="trialdays">{{__('Trial days')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" required name="trialdays" id="trialdays" type="number"
                                placeholder="Traial Days" value="{{$profile->trialdays}}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="ipd">{{__('OPD')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input name="opd" id="opd" type="checkbox"
                                placeholder="OPD" value="1" @if($profile->opd == 1) checked @endif>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="ipd">{{__('IPD')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input name="ipd" id="ipd" type="checkbox"
                                placeholder="ipd" value="1" @if($profile->ipd == 1) checked @endif>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="pathology">{{__('Pathology')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input name="pathology" id="pathology" type="checkbox"
                                placeholder="pathology" value="1" @if($profile->pathology == 1) checked @endif>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="opd">{{__('Pharmacy')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input  name="pharmacy" id="pharmacy" type="checkbox"
                                placeholder="Pharmacy" value="1" @if($profile->pharmacy == 1) checked @endif>
                        </div>
                    </div>


                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <button class="btn btn-default" type="reset">{{__('Cancel')}}</button>
                    <button class="btn btn-info pull-right" type="submit">{{__('Edit Subscription')}}</button>
                </div>
                <!-- /.box-footer -->
            </form>
        </div>
    </div>
    <div class="col-md-1"></div>
</div>


@endsection
@section('optional_scripts')
<script>
    $(function () {

        $('#example1').DataTable({
            'paging': true,
            'lengthChange': true,
            'searching': true,
            'ordering': true,
            'info': true,
            'autoWidth': false
        })
    })

</script>

@endsection
