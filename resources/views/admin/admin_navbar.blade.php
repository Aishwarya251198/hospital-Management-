<!-- Navbar -->

<nav class="main-header navbar navbar-expand navbar-white navbar-light">

  <!-- Left navbar links -->

  <ul class="navbar-nav">

    <li class="nav-item">

      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>

    </li>

    <li class="nav-item d-none d-sm-inline-block">

      <a href="{{URL::to('admin/dashboard')}}" class="nav-link">Home</a>

    </li>



  </ul>



  <!-- Right navbar links -->

  <ul class="navbar-nav ml-auto">



    @if (session()->has('adminLogin'))

    @if (session()->get('adminLogin')==true)

    <li class="nav-item">

      <a href="{{URL::to('/admin/logout')}}"><button class="btn btn-danger">Logout</button></a>



    </li>

    @endif

    @endif





  </ul>

</nav>

<!-- /.navbar -->





<!-- Main Sidebar Container -->

<aside class="main-sidebar sidebar-dark-warning elevation-4 ">

  <!-- Brand Logo -->

  <a href="{{URL::to('admin/dashboard')}}" class="brand-link">

     <img style="width:101%" src="{{ asset('assets/images/logo/logo.png') }}" >

      {{-- class="brand-image img-circle elevation-3" style="opacity: .8"> --}}

    <span class="brand-text font-weight-light"></span>

  </a>



  <!-- Sidebar -->

  <div class="sidebar">

    <!-- Sidebar user panel (optional) -->

    @if (session()->has('adminLogin'))

    @if (session()->get('adminLogin')==true)



    {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">



      <div class="image">

        <img src="{{asset('dist/img/avatar5.png')}}" class="img-circle elevation-2" alt="User Image">

      </div>

      <div class="info">

        <a href="#" class="d-block">{{session()->get('adminName')}}</a>

        <span class="badge badge-danger">{{session()->get('adminRole')}}</span>

      </div>



    </div> --}}

    @endif

    @endif





    <!-- SidebarSearch Form -->




    <!-- Sidebar Menu -->

    <nav class="mt-2">

      <ul class="nav nav-pills nav-flat nav-child-indent nav-sidebar flex-column " data-widget="treeview" role="menu"

        data-accordion="false">

        <!-- Add icons to the links using the .nav-icon class

               with font-awesome or any other icon font library -->

        <li class="nav-item">

          <a href="{{URL('admin/dashboard')}}" class="nav-link @php

            if($mainmenu==" Dashboard"){ echo "active" ; } @endphp">

            <i class="nav-icon fas fa-tachometer-alt"></i>

            <p>

              Dashboard



            </p>

          </a>

        </li>


        <li class="nav-item">

            <a href="{{URL('admin/banner')}}" class="nav-link @php

              if($mainmenu=="Banner"){ echo "active" ; } @endphp">

              <i class="nav-icon fas fa-image"></i>

              <p>

                Banner



              </p>

            </a>

          </li>

          <li class="nav-item">

            <a href="{{URL('admin/promocode')}}" class="nav-link @php

              if($mainmenu==" Coupan code"){ echo "active" ; } @endphp">

              <i class="nav-icon fas fa-gift"></i>

              <p>

                Coupon code

              </p>

            </a>

          </li>


        <li class="nav-item">

          <a href="#" class="nav-link  @php

            if($mainmenu==" Customers"){ echo "active" ; } @endphp">

            <i class="nav-icon fas fa-users"></i>

            <p>

              Customers

              <i class="fas fa-angle-left right"></i>

            </p>

          </a>

          <ul class="nav nav-treeview">





            <li class="nav-item">

              <a href="{{URL::to('admin/customers')}}" class="nav-link @php

                        if($submenu==" All Customers"){ echo "active" ; } @endphp">

                <i class="far fa-user nav-icon"></i>

                <p>Customers</p>

              </a>

            </li>














          </ul>

        </li>

        <li class="nav-item">

            <a href="{{URL::to('admin/flashsale')}}" class="nav-link @php
  
                  if($submenu=="Flash Sale"){ echo "active" ; } @endphp">
  
              <i class="fas fa-users nav-icon"></i>
  
              <p>Flash Sale</p>
  
            </a>
  
          </li>

          <li class="nav-item">

            <a href="{{URL('admin/homeslider')}}" class="nav-link @php
  
              if($mainmenu==" Home slider"){ echo "active" ; } @endphp">
  
              <i class="nav-icon fas fa-images"></i>
  
              <p>
  
                Home Slider Images
  
  
  
              </p>
  
            </a>
  
          </li>
  
  
          <li class="nav-item">

            <a href="{{URL::to('admin/membership')}}" class="nav-link @php

                      if($submenu=="Membership"){ echo "active" ; } @endphp">

              <i class="far fas fa-cogs nav-icon"></i>

              <p>Membership</p>

            </a>

          </li>
          <li class="nav-item">

            <a href="#" class="nav-link  @php
  
              if($mainmenu==" Panel Setting"){ echo "active" ; } @endphp">
  
              <i class="nav-icon fas fa-cog"></i>
  
              <p>
  
                Panel Setting
  
                <i class="fas fa-angle-left right"></i>
  
              </p>
  
            </a>
  
            <ul class="nav nav-treeview">
  
  
  
              <li class="nav-item">
  
                <a href="{{URL::to('admin/termsconditions')}}" class="nav-link @php
  
                      if($submenu==" Terms & Conditions"){ echo "active" ; } @endphp">
  
                  <i class="far fas fa-file-signature nav-icon"></i>
  
                  <p>Terms & Conditons</p>
  
                </a>
  
              </li>
  
  
  
              <li class="nav-item">
  
                <a href="{{URL::to('admin/privacypolicy')}}" class="nav-link @php
  
                      if($submenu==" Privacy & Policy"){ echo "active" ; } @endphp">
  
                  <i class="far fas fa-user-shield nav-icon"></i>
  
                  <p>Privacy & Policy</p>
  
                </a>
  
              </li>
  
  
  
  
  
              <li class="nav-item">
  
                <a href="{{URL::to('admin/aboutus')}}" class="nav-link @php
  
                      if($submenu==" About Us"){ echo "active" ; } @endphp">
  
                  <i class="far fas fa-address-card nav-icon"></i>
  
                  <p>About Us</p>
  
                </a>
  
              </li>
  
  
  
              <li class="nav-item">
  
                <a href="{{URL::to('admin/contactus')}}" class="nav-link @php
  
                      if($submenu==" Contact Us"){ echo "active" ; } @endphp">
  
                  <i class="far fas fa-phone-square nav-icon"></i>
  
                  <p>Contact Us</p>
  
                </a>
  
              </li>
  
  
  
  
  
            </ul>
  
          </li>
  

          <li class="nav-item">

            <a href="{{URL::to('admin/payment')}}" class="nav-link @php
  
              if($mainmenu=="Payment Method"){ echo "active" ; } @endphp">
  
              <i class="nav-icon fas fa-shopping-cart"></i>
  
              <p>
  
                Payment Method
  
  
  
              </p>
  
            </a>
  
          </li>
          <li class="nav-item">

            <a href="{{URL::to('admin/review')}}" class="nav-link @php

                      if($submenu=="Review"){ echo "active" ; } @endphp">

              <i class="far fas fa-user-edit nav-icon"></i>

              <p>Review</p>

            </a>

          </li>

        <li class="nav-item">

          <a href="{{URL('admin/categories')}}" class="nav-link @php

            if($mainmenu==" Categories"){ echo "active" ; } @endphp">

            <i class="nav-icon fas fa-align-justify"></i>

            <p>

             Service Categories



            </p>

          </a>

        </li>

        <li class="nav-item">

          <a href="{{URL('admin/subcategories')}}" class="nav-link @php

            if($mainmenu==" Sub Categories"){ echo "active" ; } @endphp">

            <i class="nav-icon fas fa-align-left"></i>

            <p>

              Service Sub Categories



            </p>

          </a>

        </li>

      

          





<li class="nav-item">

          <a href="{{URL::to('admin/tip')}}" class="nav-link @php

            if($mainmenu=="Tip"){ echo "active" ; } @endphp">

            <i class="nav-icon fas fa-align-justify"></i>

            <p>

Tip


            </p>

          </a>

        </li>


       




        <li class="nav-item">

          <a href="{{URL::to('admin/passwordchange')}}" class="nav-link @php

                if($submenu==" Change Password"){ echo "active" ; } @endphp">

            <i class="fas fa-key nav-icon"></i>

            <p>Change Password</p>

          </a>

        </li>




      </ul>

    </nav>

    <!-- /.sidebar-menu -->

  </div>

  <!-- /.sidebar -->

</aside>
