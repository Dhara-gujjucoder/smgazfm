<!DOCTYPE html>
<html lang="en">
   <head>
      <meta charset="utf-8">
      <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="viewport" content="width=device-width, initial-scale=1">
      <meta name="description" content="">
      <meta name="author" content="">
      <link rel="shortcut icon" href="../images/favicon.png">
      <title>{{ config('app.name', 'Laravel') }}</title>
      <link href="{{ asset('css/bootstrap.css') }}" rel="stylesheet">
      <!-- <link href="{{ asset('css/common.css') }}" rel="stylesheet"> -->
      <!-- <link href="{{ asset('css/staff-style.css') }}" rel="stylesheet"> -->
      <!-- <link href="{{ asset('css/style.css') }}" rel="stylesheet"> -->
   </head>
   <body>
      <div class="menu-ovelay"></div>
      <div class="dash">
         <div class="dash-nav">
            @include('layouts.left_sidebar')
         </div>
         <div class="dash-app">
            <div class="dass-midd-padd p-0">
               <header class="main-header">
                  <div class="mob-navbar"><a href="#!" class="menu-toggle desk-none"><img class="nav-bar-icon" src="../images/mobile-bav-icon.svg" alt=""></a></div>
                  <div class="header-row flex-center-between mob-fix-header mon-flex-wrap">
                     <div class="header-col h-title">
                        <h2>Welcome Superadmin</h2>
                     </div>
                  
                  </div>
               </header>
            
            </div>
         </div>
      </div>
      </div>
      <script src="../js/jquery-3.7.1.min.js"></script>
      <script src="../js/jquery.min.js"></script>
      <script src="../js/bootstrap.bundle.min.js"></script>
      <script src="../js/select2.js"></script>
      <script src="../js/moment.min.js"></script>
      <script src="../js/daterangepicker.min.js"></script>
      <script src="../js/chart.js"></script>
      <!-- <script src="../js/Chart.bundle.min.js"></script> -->
      <script src="../js/main.js"></script>
      <script>
         $('.js-example-basic-single').select2({
         placeholder: 'Select an option',
         minimumResultsForSearch: Infinity
         });
      </script>
      <script>
         $(".app-det-dotlink").click(function(){
               $(this).next('div').toggleClass('show-viewbtn')
           });
           $('body').click(function(evt){
              if($(evt.target).closest('.app-det-dotlink a, .app-list-btn').length)
              return;
              $(".app-viewbtn").removeClass("show-viewbtn");
           });
      </script>
      <script>
         $(function() {
         $('input[name="daterange"]').daterangepicker({
            opens: 'left'
         }, function(start, end, label) {
            console.log("A new date selection was made: " + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD'));
         });
         });
      </script>
      <script>
         $('input[name="taskdate"]').daterangepicker({
            "singleDatePicker": true,
          "drops": "up"
         }, function(start, end, label) {
         console.log('New date range selected: ' + start.format('YYYY-MM-DD') + ' to ' + end.format('YYYY-MM-DD') + ' (predefined range: ' + label + ')');
         });
      </script>
      <script>
         const ctx = document.getElementById('RevenueAnalytics');
         new Chart(ctx, {
           type: 'bar',
           data: {
             labels: ['16 Sept', '17 Sept', '18 Sept', '19 Sept', '20 Sept', '21 Sept', '22 Sept', '23 Sept', '24 Sept'],
             datasets: [{
               // label: '# of Votes',
               data: [4, 18, 16, 26, 19, 19, 27, 10, 7],
               borderWidth: 1,
               backgroundColor: 'rgba(213, 227, 254, 1)',

             },
             {
               // label: '# of Votes',
               data: [38, 22, 18, 30, 38, 22, 30, 20, 13],
               borderWidth: 1,
               backgroundColor: 'rgba(118,165,255, 1)',

             }]
           },
           options: {
               plugins: {
                  legend: {
                     display: false
                  }
               }
            }
         });
      </script>
      <script>
         const OverviewClient = document.getElementById('ClientLeadsOverview');
         const ClientLeadsOverview = new Chart(OverviewClient, {
            type: 'doughnut',
            options: {
               cutout:'80%'
            },
            data: {
            datasets: [{
            label: 'My First Dataset',
            data: [17, 17, 41, 10, 15],
            backgroundColor: [
               'rgb(236, 147, 127)',
               'rgb(168, 129, 237)',
               'rgb(115, 158, 239)',
               'rgb(237, 224, 109)',
               'rgb(124, 238, 149)',
             ],
             borderWidth: 0,
             hoverOffset: 3,
           }],


         }
          });
      </script>
      <script>
         const OverviewBudget = document.getElementById('CampaignBudget');
         const CampaignBudget = new Chart(OverviewBudget, {
             type: 'doughnut',
             options: {
               cutout:'80%'
            },
             data: {
             datasets: [{
             label: 'My First Dataset',
             data: [24, 10, 18, 24, 24],
             borderWidth: 0,
             options: {
             elements: {
               center: {
                 text: 'Red is 2/3 of the total numbers',
                 color: '#FF6384'
               }
             }
           },
             backgroundColor: [
               'rgb(115, 158, 239)',
               'rgb(168, 129, 237)',
               'rgb(236, 147, 127)',
               'rgb(124, 238, 149)',
               'rgb(237, 224, 109)',
             ],

             hoverOffset: 3
           }],
         }
          });
      </script>

<script>
         const OverviewBudgethalf = document.getElementById('myCharthalf');
         const myCharthalf = new Chart(OverviewBudgethalf, {
             type: 'doughnut',
             options: {
               cutout:'60%'
            },
             data: {
             datasets: [{
             label: 'My First Dataset',
             data: [45, 30, 15, 10],
             borderWidth: 0,
             options: {
               rotation: 1 * Math.PI,
               circumference: 1 * Math.PI,
              },
             backgroundColor: [
               'rgb(158, 162, 172)',
               'rgb(106, 113, 130)',
               'rgb(77, 83, 97)',
               'rgb(12, 17, 29)',
             ],

             hoverOffset: 3
           }],
         }
          });
      </script>

      <!-- <script>
         var options12 = {
            type: 'doughnut',
            data: {
               labels: ["Red", "Orange", "Green", "Yellow"],
               datasets: [
                  {
                           label: '# of Votes',
                           data: [25, 25, 25, 25],
                           backgroundColor: [
                              'rgba(231, 76, 60, 1)',
                              'rgba(255, 164, 46, 1)',
                              'rgba(46, 204, 113, 1)',
                              'rgba(158, 162, 172, 1)',
                           ],

                           borderWidth: 0
                        }
                  ]
            },
            options: {
               rotation: 1 * Math.PI,
                        circumference: 1 * Math.PI,
                        plugins: {
                              legend: {
                                 display: false
                              }
                           }

            },
            }
            var ctx12 = document.getElementById('chartJSContainer').getContext('2d');
            new Chart(ctx12, options12);
      </script> -->

      <script>
         new Chart($("#totelRavanueChart"), {
            type: 'line',
            data: {
                labels: [
                    'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'
                ],
                datasets: [{
                    label: 'My Dataset',
                    data: [40, 45, 47, 50, 52, 55, 57, 60, 62, 65, 67, 70,
                    ],// End data

                    borderColor: '#027A48',
                    fill: true,

                    backgroundColor: 'rgba(18,183,106,0.4)',

                }]// End datasets
            },// End data
            options: {
               plugins: {
                  legend: {
                     display: false
                  }
               }
            }
         });
      </script>

   </body>
</html>
