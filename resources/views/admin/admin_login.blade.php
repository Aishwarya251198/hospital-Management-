<!DOCTYPE html>
<html lang="en">
   <head>
      <!-- basic -->
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <!-- mobile metas -->
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="viewport" content="initial-scale=1, maximum-scale=1">
      <!-- site metas -->
      <title>Valet-Group</title>
      <meta name="keywords" content="">
      <meta name="description" content="">
      <meta name="author" content="">
      <!-- site icon -->
      <link rel="icon" href="{{ asset('assets/images/fevicon.png') }}" type="image/png" />
      <!-- bootstrap css -->
      <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}" />
      <!-- site css -->
      <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" />
      <!-- responsive css -->
      <link rel="stylesheet" href="{{ asset('assets/css/responsive.css') }}" />
      <!-- color css -->
      <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}" />
      <!-- select bootstrap -->
      <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-select.css') }}" />
      <!-- scrollbar css -->
      <link rel="stylesheet" href="{{ asset('assets/css/perfect-scrollbar.css') }}" />
      <!-- custom css -->
      <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}" />
      <!-- calendar file css -->
      <link rel="stylesheet" href="{{ asset('assets/js/semantic.min.css') }}" />
      <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
      <![endif]-->
   </head>
   <body class="inner_page login">
      <div class="full_container">
         <div class="container">
            <div class="center verticle_center full_height">
               <div class="login_section">
                  <div class="logo_login">
                     <div class="center">
                        <img width="210" src="{{ asset('assets/images/logo/logo.png') }}" alt="#" />
                     </div>
                  </div>
                  <div class="login_form">
                    <form action="{{ url('/') }}/admlogin" method="POST">
                        @csrf
                        <label>
                            <p class="text text-danger">
                                @if (session()->has('msg'))
                                    {{ session()->get('msg') }}
                                @endif
                            </p>
                        </label>

                        <div class="input-group mb-3">
                            <input type="email" name="email" value="admin@gmail.com" class="form-control"
                                value="{{ old('number') }}" placeholder="Email">
                            <div class="input-group-append">

                                <div class="input-group-text">

                                    <span class="fas fa-envelope"></span>

                                </div>

                            </div>

                        </div>

                        @error('number')
                            <label>
                                <p class="text text-danger">

                                    {{ $message }}</p>
                            </label>
                        @enderror

                        <div class="input-group mb-3">



                            <input type="password" name="password" value="admin" class="form-control"
                                placeholder="Password">



                            <div class="input-group-append">

                                <div class="input-group-text">

                                    <span class="fas fa-lock"></span>

                                </div>



                            </div>

                        </div>

                        @error('password')
                            <label>
                                <p class="text text-danger">

                                    {{ $message }}</p>
                            </label>
                        @enderror

                        <div class="row">



                            <button type="submit" class="btn btn-warning btn-block">Sign In</button>



                    </form>
                  </div>
               </div>
            </div>
         </div>
      </div>
      <!-- jQuery -->
      <script src="{{ asset('assets/js/jquery.min.js') }}"></script>
      <script src="{{ asset('assets/js/popper.min.js') }}"></script>
      <script src="{{ asset('assets/js/bootstrap.min.js') }}"></script>
      <!-- wow animation -->
      <script src="{{ asset('assets/js/animate.js') }}"></script>
      <!-- select country -->
      <script src="{{ asset('assets/js/bootstrap-select.js') }}"></script>
      <!-- nice scrollbar -->
      <script src="{{ asset('assets/js/perfect-scrollbar.min.js') }}"></script>
      <script>
         var ps = new PerfectScrollbar('#sidebar');
      </script>
      <!-- custom js -->
      <script src="{{ asset('assets/js/custom.js') }}"></script>
   </body>
</html>
