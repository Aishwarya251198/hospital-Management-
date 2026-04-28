@extends('template.main')

@section('title', $title)

@section('content_title',__("Register New User"))
@section('content_description',__("Add a New User To The System"))
@section('breadcrumbs')

<ol class="breadcrumb">
    <li><a href="{{route('dash')}}"><i class="fas fa-tachometer-alt"></i>Dashboard</a></li>
    <li class="reportgenerationive">Here</li>
</ol>
@endsection

@section('main_content')

<div class="container-fluid">
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">

            @if ($message = Session::get('success'))
            <div style="margin-top:3.5vh !importpharmacy" class="alert alert-success alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h4><i class="icon fa fa-check"></i>Success!</h4>
                New User-{{$message}} Added To The System.
            </div>
            @endif

            <div style="padding:10px;margin-top:4.5vh !importpharmacy" class="box box-primary">
                <div class="box-header with-border">
                    <h3 class="box-title">{{__('User Registration Form')}}</h3>
                </div>
                <!-- /.box-header -->
                <!-- form start -->
                <form method="POST" action="{{ url('register') }}" class="form-horizontal">
                    @csrf
                    <div class="box-body">
                        <div class="form-group">
                            <label for="name">{{__('Name Of The User')}} <span class="text-red">*</span></label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                name="name" value="{{ old('name') }}" required autocomplete="name" autofocus>
                            @error('name')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="email">{{__('Email Address')}} <span class="text-red">*</span></label>
                            <input required id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" required autocomplete="email">
                            @error('email')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>
                        <div class="form-group">
                            <label for="password">{{__('Password')}} <span class="text-red">*</span></label>
                            <input required id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password" required
                                autocomplete="new-password">
                            <span class="text-primary" role="alert">

                            </span>
                            @error('password')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password-confirm">{{__('Confirm Password')}} <span class="text-red">*</span></label>
                            <input required id="password-confirm" type="password" class="form-control"
                                name="password_confirmation" required autocomplete="new-password">
                        </div>

                        <div class="form-group">
                            <label>{{__('Contact No :')}} </label>
                            <input required type="number" class="form-control" name="contactno"
                                placeholder="Enter Your Contact No...">
                        </div>

                        <div class="form-group">
                            <label for="user-type">{{ __('Select User Type') }} <span class="text-red">*</span></label>
                            <select required id="user-type" type="select" class="form-control" name="user_type"
                                required>
                                <option selected>Please Select</option>
                                @foreach( $addusertyp as $row )
                                <option value="{{ $row->id }}">{{ $row->addusertype }}</option>
                                  @endforeach


                            </select>
                        </div>
                           <div class="form-group">



                            <div class="form-group">
                                <input type="checkbox" id="opd" name="opd" value="1">
                                <label for="Documents">OPD</label>
                            </div>
                      </div>

                      <div class="form-group">


                        <div class="form-group">
                            <input type="checkbox" id="ipd" name="ipd" value="1">
                            <label for="Documents">IPD</label>
                        </div>
                  </div>

                   <div class="form-group">

                            <div class="form-group">
                                <input type="checkbox" id="pharmacy" name="pharmacy" value="1">
                                <label for="Documents">Pharmacy</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="pathology" name="pathology" value="1">
                                 <label for="Documents">Pathology</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="users" name="users" value="1">
                                <label for="Documents">Users</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="profile" name="profile" value="1">
                                <label for="Documents">Profile</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="notice" name="notice" value="1">
                                <label for="Documents">Notice</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="statistic" name="statistic" value="1">
                                <label for="Documents">Statistics</label>
                            </div>
                      </div>
                       <div class="form-group">


                            <div class="form-group">
                                <input type="checkbox" id="reportgeneration" name="reportgeneration" value="1">
                                <label for="Documents">Report Generation</label>
                            </div>
                      </div>

                      <div class="form-group">


                        <div class="form-group">
                            <input type="checkbox" id="hr" name="hr" value="1">
                            <label for="Documents">HR</label>
                        </div>
                  </div>
                      
               
                        <div class="form-group">
                            <label>{{__('Doctor Charge :')}} </label>
                            <input type="text" class="form-control" name="drchrge"
                                placeholder="Doctor Charge...">
                        </div>


                        <!-- /.box-body -->

                        <div>

                            <button type="submit" class="pull-right btn btn-primary">{{__('Register')}}</button>

                        </div>

                    </div>

                </form>
            </div>
        </div>
        <div class="col-md-1"></div>
    </div>
    <div class="row">
        <div class="col-md-1"></div>
        <div class="col-md-10">
            <div class="box">
                <div class="box-header">
                    <h3 class="box-title">{{__('User Details')}}</h3>
                </div>
                <!-- /.box-header -->
                <div class="box-body">
                    <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">
                        <br>
                        <table id="example1" class="table table-bordered table-striped dataTable" role="grid"
                        aria-describedby="example1_info">
                        <thead>
                            <tr>
                                <th>{{__('User Name.')}}</th>
                                <th>{{__('Email.')}}</th>
                                <th>{{__('User Type')}}</th>
                                <th>{{__('Doctor Charge')}}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data as $app)
                            <tr>
                                <td>{{$app->name}}</td>
                                <td>{{$app->email}}</td>
                                <td>{{$app->user_type}}</td>
                                <td>{{$app->drchrge}}</td>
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
@endsection
