@extends('template.auth')

@section('content')


<style>
    .logo-block{
        width: 160px;
        height: 160px;
        position: absolute;
        top: -124px;
        border-radius: 50%;
        overflow: hidden;
        background: white;
        padding: 16px;
        left: calc(50% - 80px);
    }
    
    .login-container{
        background:white;
        border-radius:40px;
    }
    
    .login-container form{
        margin-top:30px;
    }
    
    .form-control{
        border:none;
        border-bottom:2px solid #2390cf;
        background-color:#00000012;
        border-radius:0;
        transition:all 0.5s linear;
    }
    
    .form-control:focus{
        border:1px solid #2390cf;
        box-shadow:none;
        background-color:#00000012;
    }
    
    .login-container form .login-btn{
        width:100%;
        background:#2390cf;
        color:white;
        border:none;
    }
</style>

<div id="content" class="container h-100">
    <div class="row  h-100 justify-content-center align-items-center">
        <div class="border border-white col-11 col-lg-6 col-md-7 col-sm-9 m-5 p-5 login-container">
            <div class="row">
                
                <div class="col-12 mt-2 position-relative">
                    
                    <div class="logo-block">
                        <img class="text-center mx-auto d-block border-0 img-thumbnail"
                            src="./images/logo.png" alt="">
                        <!--<h3 class="mt-2 text-center mb-5">Hospital Management</h3>-->
                    </div>
                    
                    <form method="post" action="{{ route('login') }}">
                            @csrf
                        <h3 class="text-center mb-5 text-secondary">Login</h3>
                        <div class="form-group">
                            <input id="email" class="form-control @error('email') border-danger @enderror" style="height: 2.2rem;"
                                type="email" placeholder="Username" name="email" autocomplete="email" autofocus>
                                @error('email')
                                <span class="text-danger" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <input id="password" placeholder="Password" style="height: 2.2rem;"
                                class="form-control @error('password') border-danger @enderror" type="password" name="password" autocomplete="current-password">
                                @error('password')
                                <span class="text-danger" role="alert">
                                    <small>{{ $message }}</small>
                                </span>
                            @enderror
                        </div>
                        
                        <div class="d-flex justify-content-between my-5">

                            <div class="ml-1 mb-1 custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                <label class="custom-control-label" for="remember">Remember Me</label>
                            </div>
                        
                            @if (Route::has('password.request'))
                            <a class="text-decoration-none" href="{{ route('password.request') }}">
                                {{ __('Forgot Your Password?') }}
                            </a>
                            @endif
                            
                        </div>
                        
                        <input class="login-btn" style="height: 2.2rem;" value="Login"
                            type="submit" name="">
                    </form>

                </div>
            </div>

        </div>

    </div>
</div>
@endsection
