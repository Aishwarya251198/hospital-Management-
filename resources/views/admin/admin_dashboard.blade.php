@php

    $mainmenu="Dashboard";

    $submenu="Dashboard";



@endphp

@extends('admin/admin_layout')



@section('container')

  <!-- Small boxes (Stat box) -->

  <div class="row">

      <div class="col-lg-4 col-6">

        <!-- small box -->

        <div class="small-box bg-info">

          <div class="inner">

            <h3>{{ $subcategorycount }}</h3>



            <p>Subcategory</p>

          </div>

          <div class="icon">

            <i class="fas fa-shopping-cart"></i>

          </div>


        </div>

      </div>





      <div class="col-lg-4 col-6">

        <!-- small box -->

        <div class="small-box bg-warning">

          <div class="inner">

            <h3>{{ $categorycount }}</h3>



            <p>Category</p>

          </div>

          <div class="icon">

            <i class="fas fa-cubes"></i>

          </div>


        </div>

      </div>





      <div class="col-lg-4 col-6">

        <!-- small box -->

        <div class="small-box bg-danger">

          <div class="inner">

            <h3>{{ $datacount }}</h3>



            <p>Registered Customers</p>

          </div>

          <div class="icon">

            <i class="fas fa-users"></i>

          </div>


        </div>

      </div>





    <!-- ./col -->

  </div>

 


  </div>

  <!-- /.row (main row) -->



@endsection





@section('jquery')





            <script>

                $(function () {





                    var areaChartData = {

      labels  : ['January', 'February', 'March', 'April', 'May', 'June', 'July'],

      datasets: [

        {

          label               : 'Digital Goods',

          backgroundColor     : 'rgba(60,141,188,0.9)',

          borderColor         : 'rgba(60,141,188,0.8)',

          pointRadius          : false,

          pointColor          : '#3b8bba',

          pointStrokeColor    : 'rgba(60,141,188,1)',

          pointHighlightFill  : '#fff',

          pointHighlightStroke: 'rgba(60,141,188,1)',

          data                : [28, 48, 40, 19, 86, 27, 90]

        },

        {

          label               : 'Electronics',

          backgroundColor     : 'rgba(210, 214, 222, 1)',

          borderColor         : 'rgba(210, 214, 222, 1)',

          pointRadius         : false,

          pointColor          : 'rgba(210, 214, 222, 1)',

          pointStrokeColor    : '#c1c7d1',

          pointHighlightFill  : '#fff',

          pointHighlightStroke: 'rgba(220,220,220,1)',

          data                : [65, 59, 80, 81, 56, 55, 40]

        },

      ]

    }







    //-------------

    //- BAR CHART -

    //-------------

    var barChartCanvas = $('#barChart').get(0).getContext('2d')

    var barChartData = $.extend(true, {}, areaChartData)

    var temp0 = areaChartData.datasets[0]

    var temp1 = areaChartData.datasets[1]

    barChartData.datasets[0] = temp1

    barChartData.datasets[1] = temp0



    var barChartOptions = {

      responsive              : true,

      maintainAspectRatio     : false,

      datasetFill             : false

    }



    new Chart(barChartCanvas, {

      type: 'bar',

      data: barChartData,

      options: barChartOptions

    })













 //-------------

    //- DONUT CHART -

    //-------------

    // Get context with jQuery - using jQuery's .get() method.

    var donutChartCanvas = $('#donutChart').get(0).getContext('2d')

    var donutData        = {

      labels: [

          'Chrome',

          'IE',

          'FireFox',

          'Safari',

          'Opera',

          'Navigator',

      ],

      datasets: [

        {

          data: [700,500,400,600,300,100],

          backgroundColor : ['#f56954', '#00a65a', '#f39c12', '#00c0ef', '#3c8dbc', '#d2d6de'],

        }

      ]

    }

    var donutOptions     = {

      maintainAspectRatio : false,

      responsive : true,

    }

    //Create pie or douhnut chart

    // You can switch between pie and douhnut using the method below.

    new Chart(donutChartCanvas, {

      type: 'doughnut',

      data: donutData,

      options: donutOptions

    })



    //---







                })





            </script>



@endsection

