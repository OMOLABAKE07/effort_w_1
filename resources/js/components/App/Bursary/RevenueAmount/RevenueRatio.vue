<template>
    <div class="example">
        <div class="row">
            <div class="col-md-4"></div>
        </div>
      <div class="card">
        <div class="card-body">
        <apexchart height="350" type="bar" :options="chartOptions" :series="series"></apexchart>
      </div>
      </div>
    </div>
  </template>
  
  <script>
    import VueApexCharts from 'vue-apexcharts'
    export default {
      name: 'ReconciliationGraph',
      components: {
        'apexchart': VueApexCharts,
        "font-awesome-icon": FontAwesomeIcon,
      },
      props:{
        
      },
      data: function () {
        return {
            chartOptions: {
            chart: {
              type: 'bar',
              height: 350
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: '55%',
                endingShape: 'rounded'
              },
            },
            dataLabels: {
              enabled: false
            },
            stroke: {
              show: true,
              width: 2,
              colors: ['transparent']
            },
            xaxis: {
              categories: ['School Fees', 'Acceptance Fee', 'App Fee', 'Transport Fee', 'PTA Fee', 'Hostel Fee', 'Library Fee'],
            },
            yaxis: {
              title: {
                // text: '$ (thousands)'
              }
            },
            fill: {
              opacity: 1,
              colors: ['#4B4FB3CC'], // Change the color of the bars here
              // colors: ['#5A67D8'] // Change the color of the bars here
            },
            tooltip: {
              y: {
                formatter: function (val) {
                  return "$ " + val + " thousands"
                }
              }
            }
          },
          series: [{
           
            data: [50000, 75000, 100000, 20000, 40000,160000, 70000, ],
          }, {
           
          }],
        }
      },
      methods: {
       
  
       
      },
      mounted(){
      }
    }
  </script>