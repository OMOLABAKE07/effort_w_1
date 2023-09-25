<template>
    <div class="example">
      <apexchart height="350" type="bar" :options="chartOptions" :series="series"></apexchart>
      <div class="text-center">
        <!-- <button @click="updateChart" class="btn btn-primary">Update!</button> -->
      </div>
    </div>
  </template>
  
  <script>
    import VueApexCharts from 'vue-apexcharts'
  
    export default {
      name: 'SchoolAnalyticsChart',
      components: {
        'apexchart': VueApexCharts
  
      },
      props:{
        // admClassCountAll:Object,
      },
      data: function () {
        return {
          chartOptions: {
            plotOptions: {
              bar: {
                horizontal: false,
                endingShape: 'rounded',
                columnWidth: '55%',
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
              categories: 
              ["January", "February", "March", "April", "May", "June", 'July',
                'August', 'September', 'October', 'November', 'December'],
            },
            yaxis: {
              title: {
                text: 'Student, School and Staff count'
              }
            },
            fill: {
              opacity: 1
            },
            tooltip: {
              y: {
                formatter: function (val) {
                  return " " + val
                }
              }
            }
          },
          series: [{
            name: 'Schools',
            data: [100, 72, 75, 72, 38, 16, 72, 75, 72, 38, 16, 200]
          }, {
            name: 'Students',
            data: [200, 300, 350, 92, 128, 116, 52, 130, 78, 340, 200, 100]
          }, {
            name: 'Staff',
            data: [150, 30, 35, 23, 120, 110, 83, 17, 31, 34, 290, 130]
          }],
        }
      },
      methods: {
        updateChart() {
          const max = 100;
          const min = 20;
          let newSeries = [];
  
          this.series.map((s) => {
            const data = s.data.map(() => {
              return Math.floor(Math.random() * (max - min + 1)) + min
            })
            newSeries.push({data})
          })
  
          this.series = newSeries
        },
  
        //  function to get all class count bar chart display
      // getAdmitedClassCountAll(filters = null, url = false){
      //     this.Loading = true;
      //     let uri = url ? url : this.$route("app.admission.report.overview.dashboard");
      //     axios
      //         .post(uri, {})
      //         .then((res) => {     
      //             this.admClassCountAll = res.data;  
      //             console.log(this.admClassCountAll,3333);    
      //         })
      //         .catch((err) => {
      //             // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
      //         })
      //         .finally(() => {
      //             this.Loading = false;
      //         });
      // },
      },
      mounted(){
      }
    }
  </script>
  