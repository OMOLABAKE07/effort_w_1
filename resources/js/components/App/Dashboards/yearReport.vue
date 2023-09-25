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
    name: 'yearReport',
    components: {
      'apexchart': VueApexCharts

    },
    props:{
      AllData:Object,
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
            ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
          },
          yaxis: {
            title: {
              text: 'Amount Paid and Amount Owed'
            }
          },
          fill: {
            opacity: 1
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return "#" + val + ""
              }
            }
          }
        },
        series: [{
          name: (typeof this.AllData.oweData[0] === 'undefined')?'': "Amount Owed",
          data: this.AllData.oweData
        }, {
          name: (typeof this.AllData.paidData[1] === 'undefined')?'': "Amount Paid",
          data: this.AllData.paidData
        },
        //  {
        //   name: (typeof this.AllData.last_three_sessions[2] === 'undefined')?'': this.AllData.last_three_sessions[2].sesname,
        //   data: this.AllData.first_adm
        // }
        ],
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
    //             this.AllData = res.data;  
    //             console.log(this.AllData,3333);    
    //         })
    //         .catch((err) => {
    //             // swal("Error", this.getMessage("fetchError", ['Admission Report']), "error");
    //         })
    //         .finally(() => {
    //             this.Loading = false;
    //         });
    // },
    },
    
  }
</script>
