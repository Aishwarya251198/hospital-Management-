@extends('template.main')

@section('title', $title)

@section('content_title',__("Subscription"))
@section('content_description',__("Subscription"))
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
                <h3 class="box-title">{{__('Add Subscription')}}</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->

            <form method="POST" action="{{route('store')}}" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="name">{{__('Name')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="name" required id="name" type="text"
                                placeholder="Name">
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
                                placeholder="">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="trialdays">{{__('Trial days')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" required name="trialdays" id="trialdays" type="number"
                                placeholder="trialdays">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="ipd">{{__('OPD')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input required name="opd" id="opd" type="checkbox" value="1"
                                placeholder="opd">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="ipd">{{__('IPD')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input required name="ipd" id="ipd" value="1" type="checkbox"
                                placeholder="ipd">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="pathology">{{__('Pathology')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input value="1" required name="pathology" id="opd" type="checkbox"
                                placeholder="pathology">
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="opd">{{__('Pharmacy')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input value="1" required name="pharmacy" id="pharmacy" type="checkbox"
                                placeholder="Pharmacy">
                        </div>
                    </div>
                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <button class="btn btn-default" type="reset">{{__('Cancel')}}</button>
                    <button class="btn btn-info pull-right" type="submit">{{__('Add Subscription')}}</button>
                </div>
                <!-- /.box-footer -->
            </form>
        </div>
    </div>
    <div class="col-md-1"></div>
</div>

<div style="padding:3%" class="row">
    <div class="col-md-1"></div>
    <div class="col-md-10">
        <div class="box">
            <div class="box-header">
                <h3 class="box-title">{{__('Subscription Details')}}</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">

                    <br>
                    <table id="example1" class="table table-bordered table-striped dataTable" role="grid"
                        aria-describedby="example1_info">
                        <thead>
                            <tr>
                                <th>{{__('Name.')}}</th>
                                <th>{{__('Price')}}</th>
                                <th>{{__('Trial Days')}}</th>
                                <th>{{__('IPD')}}</th>
                                <th>{{__('OPD')}}</th>
                                <th>{{__('Pathology')}}</th>
                                <th>{{__('Pharmacy')}}</th>
                                <th>{{__('Action')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($subscription as $app)
                            <tr>
                                <td>{{$app->name}}</td>
                                <td>{{$app->price}}</td>
                                <td>{{$app->trialdays}}</td>
                                <td>@if($app->ipd == 1) Active @else Inactive @endif</td>
                                <td>@if($app->opd == 1) Active @else Inactive @endif</td>
                                <td>@if($app->pathology == 1) Active @else Inactive @endif</td>
                                <td>@if($app->pharmacy == 1) Active @else Inactive @endif</td>
                                <td>
                                    <a href="{{ route('edit', $app->id)}}" target="_blank"><button type="submit" class="btn btn-success">Edit</button></a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <!--<tfoot>-->
                        <!--    <th>{{__('Name.')}}</th>-->
                        <!--    <th>{{__('Price')}}</th>-->
                        <!--    <th>{{__('Trial Days')}}</th>-->
                        <!--    <th>{{__('IPD')}}</th>-->
                        <!--    <th>{{__('OPD')}}</th>-->
                        <!--    <th>{{__('Pathology')}}</th>-->
                        <!--    <th>{{__('Pharmacy')}}</th>-->
                        <!--    <th>{{__('Action')}}</th>-->

                        <!--</tfoot>-->
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-1"></div>
    <!-- /.box-body -->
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
