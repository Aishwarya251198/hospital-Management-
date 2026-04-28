@extends('template.main')

@section('title', $title)

@section('content_title',__("Add Employee"))
@section('content_description',__("Add Employee"))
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
                <h3 class="box-title">{{__('Add Employee')}}</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->

            <form method="POST" action="{{url('hr-store')}}" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="employeename">{{__('Employee Name')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control"  name="employeename" required id="employeename" type="text"
                                placeholder="Employee Name">
                        </div>
                    </div>

                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="checkin">{{__('Checkin')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="checkin" required id="checkin" type="datetime"
                                placeholder="Checkin">
                        </div>
                    </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="addusertype">{{__('Checkout')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="checkout" required id="checkput" type="datetime"
                                placeholder="Checkout">
                        </div>
                    </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="addusertype">{{__('Salary')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="salary" required id="salary" type="text"
                                placeholder="Salary">
                        </div>
                    </div>
                     <div class="form-group">
                        <label class="col-sm-2 control-label" for="addusertype">{{__('Leave Date')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="leavedate" required id="leavedate" type="date"
                                placeholder="Leave Date">
                        </div>
                    </div>
                 
                   
                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <button class="btn btn-default" type="reset">{{__('Cancel')}}</button>
                    <button class="btn btn-info pull-right" type="submit">{{__('Add Employee')}}</button>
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
                <h3 class="box-title">{{__('Employee Details')}}</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">

                    <br>
                    <table id="example1" class="table table-bordered table-striped dataTable" role="grid"
                        aria-describedby="example1_info">
                        <thead>
                            <tr>
                                <th>{{__('#.')}}</th>
                                <th>{{__('Employee Name.')}}</th>
                                <th>{{__('Checkin.')}}</th>
                                <th>{{__('Checkout.')}}</th>
                                <th>{{__('Salary.')}}</th>
                                <th>{{__('Leavedate.')}}</th>
                             
                                <th>{{__('Action')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            <?php $i = 1;?>    
                            @foreach ($hr as $app)
                            <tr>
                                <td>{{ $i }}</td>
                                <td>{{$app->employeename}}</td>
                                <td>{{$app->checkin}}</td>
                                <td>{{$app->checkout}}</td>
                                <td>{{$app->salary}}</td>
                                <td>{{$app->leavedate}}</td>
                               
                               
                                <td>
                                <a href="{{ url('hr-edit', $app->id)}}"><button type="submit" class="btn btn-success">Edit</button></a>
                               
                            </td>
                            </tr>
                            <?php $i++;?>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <th>{{__('Name.')}}</th>
                           
                        </tfoot>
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
