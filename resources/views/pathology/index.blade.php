@extends('template.main')

@section('title', $title)

@section('content_title',__("Pathology Management"))
@section('content_description',__("Pathology Management"))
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
                <h3 class="box-title">{{__('Add New Pathology')}}</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->

            <form method="POST" action="{{route('add-pathology')}}" class="form-horizontal">
                @csrf
                <div class="box-body">
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="testname">{{__('Test Name')}}<span style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" name="testname" required id="testname" type="text"
                                placeholder="Test Name">
                        </div>
                    </div>


                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="testcategory">{{__('Test Category')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <select class="form-control" name="testcategory" id="testcategory">
                                @foreach ($doc as $testcategory)
                                <option>---Select Test Category----</option>
                                <option value="{{$testcategory->id}}"> {{ucWords($testcategory->categoryname)}}</option>
                                @endforeach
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
                        <label class="col-sm-2 control-label" for="tax">{{__('Tax')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <select id="tax" name="tax" class="form-control ddtax">

                                <option value="0">GST 0 [0%]</option>

                                <option value="5">GST 5 [5%]</option>

                                <option value="12">GST 12 [12%]</option>

                                <option value="18">GST 18 [18%]</option>

                                <option value="28">GST 28 [28%]</option>

                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="col-sm-2 control-label" for="reportdays">{{__('Report Days')}}<span
                                style="color:red">*</span></label></label>

                        <div class="col-sm-10">
                            <input class="form-control" required name="reportdays" id="reportdays" type="number"
                                placeholder="Report days">
                        </div>
                    </div>



                </div>
                <!-- /.box-body -->
                <div class="box-footer">
                    <button class="btn btn-default" type="reset">{{__('Cancel')}}</button>
                    <button class="btn btn-info pull-right" type="submit">{{__('Add Pathology')}}</button>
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
                <h3 class="box-title">{{__('Pathology Details')}}</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
                <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">

                    <br>
                    <table id="example1" class="table table-bordered table-striped dataTable" role="grid"
                        aria-describedby="example1_info">
                        <thead>
                            <tr>
                                <th>{{__('Test Name.')}}</th>
                                <th>{{__('Test Category')}}</th>
                                <th>{{__('Price')}}</th>
                                <th>{{__('Tax')}}</th>
                                <th>{{__('Report Days')}}</th>
                                <th>{{__('Action')}}</th>

                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $app)
                            <tr>
                                <td>{{$app->testname}}</td>
                                <td>{{ucWords(App\Category::find($app->testcategory)->categoryname)}}</td>
                                <td>{{$app->price}}</td>
                                <td>{{$app->tax}}</td>
                                <td>{{$app->reportdays}}</td>
                                <td>
                                <a href="{{ route('pathologyinv', $app->id)}}" target="_blank"><button type="submit" class="btn btn-success">Print</button></a>
                            </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <th>{{__('Test Name.')}}</th>
                            <th>{{__('Category Name')}}</th>
                            <th>{{__('Price')}}</th>
                            <th>{{__('Tax')}}</th>
                            <th>{{__('Report Days')}}</th>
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
