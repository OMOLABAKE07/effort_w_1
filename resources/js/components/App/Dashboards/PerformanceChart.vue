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
    name: 'SubjectPerformanceChart',
    components: {
      'apexchart': VueApexCharts

    },
    props:{
      subjPerf:Object,
    },
    data: function () {
      return {
        chartOptions: {
          plotOptions: {
            bar: {
              horizontal: false,
              endingShape: 'rounded',
              columnWidth: '55%',
              // subjPerf:{
              //   first_performance: '',
              //   second_performance: '',
              //   third_performance: ''
              // }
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
            this.subjPerf.allSessions,
          },
          yaxis: {
            title: {
              text: 'Average Scores'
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
          name: (typeof this.subjPerf.terms[0] === 'undefined')?'': this.subjPerf.terms[0].term_name,
          // data: [66, 66]
          data: this.subjPerf.first_performance
        }, {
          name: (typeof this.subjPerf.terms[1] === 'undefined')?'': this.subjPerf.terms[1].term_name,
          // data: [0, 0]
          data: this.subjPerf.second_performance
        },
        {
          name: (typeof this.subjPerf.terms[2] === 'undefined')?'': this.subjPerf.terms[2].term_name,
          // data: [53,0]
          data: this.subjPerf.third_performance
        }
        
        ,
        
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
    // getStudentPerformance(){
      
    //     this.Loading = true;
    //     let url = this.$route("app.admission.report.overview.studentPerformance");
    //     axios
    //         .post(url, this.filters)
    //         .then((res) => {
              
    //            this.subjPerf = res.data;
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
