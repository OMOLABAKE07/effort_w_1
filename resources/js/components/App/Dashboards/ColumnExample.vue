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
    name: 'ColumnExample',
    components: {
      'apexchart': VueApexCharts

    },
    props:{
      admClassCountAll:Object,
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
            this.admClassCountAll.class,
          },
          yaxis: {
            title: {
              text: 'Number of students'
            }
          },
          fill: {
            opacity: 1
          },
          tooltip: {
            y: {
              formatter: function (val) {
                return " " + val + " students"
              }
            }
          }
        },
        series: [{
          name: (typeof this.admClassCountAll.last_three_sessions[0] === 'undefined')?'': this.admClassCountAll.last_three_sessions[0].sesname,
          data: this.admClassCountAll.third_adm
        }, {
          name: (typeof this.admClassCountAll.last_three_sessions[1] === 'undefined')?'': this.admClassCountAll.last_three_sessions[1].sesname,
          data: this.admClassCountAll.second_adm
        }, {
          name: (typeof this.admClassCountAll.last_three_sessions[2] === 'undefined')?'': this.admClassCountAll.last_three_sessions[2].sesname,
          data: this.admClassCountAll.first_adm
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
