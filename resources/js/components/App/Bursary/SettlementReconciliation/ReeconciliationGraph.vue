<template>
    <div class="example">
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-8 ">
                            <div class="col-12 mb-3 btn-actions-pane-right">
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">Duration</span>
                                    </div>
                                    <select class="form-control custom-select" v-model="selectedClass">

                                        <option value="">This Week</option>
                                        <option value="">This Month</option>

                                    </select>
                                </div>
                            </div>
                        </div>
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
        'apexchart': VueApexCharts
  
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
              opacity: 1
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
            name: '', // the name of what this bar represents
            data: [44, 55, 57, 56, 61, 58, 63]
          }, {
            name: '',  // the name of what this bar represents
            data: [35, 41, 36, 26, 45, 48, 52]
          }],
        }
      },
      methods: {
       
  
       
      },
      mounted(){
      }
    }
  </script>
  